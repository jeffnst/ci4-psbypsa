<?php
// Modules/Login/Controllers/OAuthController.php
namespace App\Modules\Login\Controllers;

use App\Controllers\BaseController;
use App\Modules\Login\Models\OauthIdentityModel;
use App\Modules\Login\Models\AdminUserModel;   // admin
use App\Modules\Login\Models\MemberModel; // member
use App\Modules\Login\Models\ClientModel; // client;
use Ramsey\Uuid\Uuid;

class OAuthController extends BaseController
{
    // mapping audience → model, kolom, kebijakan
    private array $audMap = [
        'admin'  => [
            'subject_type'       => 'user',
            'model'              => AdminUserModel::class,
            'email_field'        => 'email',
            'name_field'         => 'fullname',
            'status_field'       => 'status_user',
            'avatar_field'       => 'avatar_url',
            'allow_auto_register'=> false,
            'session_key'        => 'auth',             // sudah dipakai di project
            'redirect'           => 'dashboard/admin',
        ],
        'client' => [
            'subject_type'       => 'client',
            'model'              => ClientModel::class,
            'email_field'        => 'email',
            'name_field'         => 'fullname',           
            'status_field'       => 'status_client',
            'avatar_field'       => 'logo_url',         // atau null bila tidak ada
            'allow_auto_register'=> false,
            'session_key'        => 'client_auth',
            'redirect'           => 'dashboard/client',
        ],
        'member' => [
            'subject_type'       => 'member',
            'model'              => MemberModel::class,
            'email_field'        => 'email',
            'name_field'         => 'fullname',
            'status_field'       => 'status_member',
            'avatar_field'       => 'avatar_url',
            'allow_auto_register'=> true,               // boleh register otomatis
            'session_key'        => 'member_auth',
            'redirect'           => 'member/dashboard',
        ],
    ];

    private function makeCurlClient()
    {
        $cafile = env('SSL_CAFILE');
        $capath = env('SSL_CAPATH');

        return service('curlrequest', [
            'http_errors' => false,
            'verify'      => false,
            'curl'        => array_filter([
                CURLOPT_CAINFO => $cafile ?: null,
                CURLOPT_CAPATH => $capath ?: null,
            ]),
            'timeout'     => 10,
        ]);
    }

    private function getCfg(string $aud): array
    {
        if (!isset($this->audMap[$aud])) {
            throw new \RuntimeException('Audience tidak dikenali');
        }
        return $this->audMap[$aud];
    }

    private function redirectUri(string $aud): string
    {
        $base = rtrim((string) env('GOOGLE_REDIRECT_URI'), '/');
        return "{$base}/{$aud}";
    }

    public function start(string $aud)
    {
        $cfg     = $this->getCfg($aud);
        $state   = bin2hex(random_bytes(16));
        session()->set("oauth_state_{$aud}", $state);

        $params = http_build_query([
            'client_id'     => env('GOOGLE_CLIENT_ID'),
            'redirect_uri'  => $this->redirectUri($aud),
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'access_type'   => 'offline',
            'prompt'        => 'consent',
            'state'         => $state,
        ]);

        return redirect()->to('https://accounts.google.com/o/oauth2/v2/auth?'.$params);
    }

    public function callback(string $aud)
    {
        $cfg   = $this->getCfg($aud);
        $state = $this->request->getGet('state');
        $code  = $this->request->getGet('code');

        write_log('oauth','cfg :'. print_r($cfg, true));
        if (!$state || $state !== session()->get("oauth_state_{$aud}")) {
            return redirect()->to(site_url("login-{$aud}?error=state"));
        }

        $client = $this->makeCurlClient();

        // tukar code -> token
        $tokenResp = $client->post('https://oauth2.googleapis.com/token', [
            'form_params' => [
                'code'          => $code,
                'client_id'     => env('GOOGLE_CLIENT_ID'),
                'client_secret' => env('GOOGLE_CLIENT_SECRET'),
                'redirect_uri'  => $this->redirectUri($aud),
                'grant_type'    => 'authorization_code',
            ],
        ]);
        $token = json_decode($tokenResp->getBody(), true);
        if (!isset($token['access_token'])) {
            return redirect()->to(site_url("login-{$aud}?error=token"));
        }

        // ambil profil
        $userResp = $client->get('https://openidconnect.googleapis.com/v1/userinfo', [
            'headers' => ['Authorization' => 'Bearer '.$token['access_token']],
        ]);
        $info = json_decode($userResp->getBody(), true);
        $sub      = (string)($info['sub'] ?? '');
        $email    = (string)($info['email'] ?? '');
        $verified = (bool)  ($info['email_verified'] ?? false);
        $name     = (string)($info['name'] ?? '');
        $avatar   = (string)($info['picture'] ?? '');

        if (!$sub) {
            return redirect()->to(site_url("login-{$aud}?error=profile"));
        }

        write_log('oauth', 'info: '.json_encode($info, JSON_PRETTY_PRINT));

        $Ident = new OauthIdentityModel();
        $Model = new ($cfg['model'])();

        // Cari identity existing
        $identity = $Ident->where([
            'subject_type' => $cfg['subject_type'],
            'provider'     => 'google',
            'provider_uid' => $sub,
        ])->first();

        $subjectId = null;

        if ($identity) {
            $subjectId = (int)$identity['subject_id'];
            // refresh token
            $Ident->update($identity['id'], [
                'access_token'  => $token['access_token'] ?? null,
                'refresh_token' => $token['refresh_token'] ?? $identity['refresh_token'],
                'expires_at'    => isset($token['expires_in']) ? date('Y-m-d H:i:s', time()+ (int)$token['expires_in']) : $identity['expires_at'],
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);
        } else {
            // belum ada identity
            // cari akun by email
            $emailField = $cfg['email_field'];
            $acct = $email ? $Model->where($emailField, $email)->first() : null;

            write_log('oauth', 'acct  :'. print_r($acct, true));

            if (!$acct) {
                // tidak ada akun
                if (!$cfg['allow_auto_register']) {
                    // admin/client: harus sudah terdaftar
                    return redirect()->to(site_url("login-{$aud}?error=not_registered"));
                }
                // member: buat akun baru
                $data = [];
                // map field yang mungkin ada
                if ($emailField) $data[$emailField] = $email ?: null;
                if (!empty($cfg['name_field']))   $data[$cfg['name_field']] = $name ?: null;
                if (!empty($cfg['avatar_field'])) $data[$cfg['avatar_field']] = $avatar ?: null;

                // isikan flag verified bila dapat dari Google
                if (property_exists($Model, 'allowedFields') && in_array('email_verified_at', $Model->allowedFields ?? [], true)) {
                    $data['email_verified_at'] = $verified ? date('Y-m-d H:i:s') : null;
                }

                // siapkan field lain (status, role default, uuid) sesuai skema tabel kamu
                // contoh umum:
                if (in_array($cfg['status_field'], $Model->allowedFields ?? [])) {
                    $data[$cfg['status_field']] = 'active';
                    write_log('oauth', '196-status_field:'. print_r($cfg['status_field'], true));
                }
                if(in_array('uuid', $Model->allowedFields ?? [])) {
                    $data['uuid'] =  Uuid::uuid4()->toString();
                    write_log('oauth', '200-uuid:'. print_r($data['uuid'], true));
                }
                
               
                
                //write_log('oauth','201-uuid:'. print_r(array_key_exists('uuid', $Model->allowedFields), true) );
                write_log('oauth','allowedFields :' .print_r($Model->allowedFields, true));

                $subjectId = (int)$Model->insert($data, true);
                write_log('oauth', 'lastQuery: '. $Model->getLastQuery());
            } else {
                $subjectId = (int)$acct['id'];
                // perbarui profil dasar yang kosong
                $updates = [];
                if (!empty($cfg['name_field'])   && empty($acct[$cfg['name_field']])   && $name)   $updates[$cfg['name_field']] = $name;
                if (!empty($cfg['avatar_field']) && empty($acct[$cfg['avatar_field']]) && $avatar) $updates[$cfg['avatar_field']] = $avatar;
                if (in_array('email_verified_at', $Model->allowedFields ?? [], true) && empty($acct['email_verified_at']) && $verified) {
                    $updates['email_verified_at'] = date('Y-m-d H:i:s');
                }
                write_log('oauth', 'updates: '. print_r($updates, true));
                if ($updates) $Model->update($subjectId, $updates);
                write_log('oauth','217-updateQuery: '. $Model->getLastQuery());
            }

            // simpan identity
            $Ident->insert([
                'subject_type'  => $cfg['subject_type'],
                'subject_id'    => $subjectId,
                'provider'      => 'google',
                'provider_uid'  => $sub,
                'email'         => $email ?: null,
                'access_token'  => $token['access_token'] ?? null,
                'refresh_token' => $token['refresh_token'] ?? null,
                'expires_at'    => isset($token['expires_in']) ? date('Y-m-d H:i:s', time()+ (int)$token['expires_in']) : null,
                'created_at'    => date('Y-m-d H:i:s'),
            ]);
        }

        // set session sesuai audience
        $acct = $Model->find($subjectId) ?: [];
        $sessKey = $cfg['session_key'];
        write_log('oauth', '229-acct  :'. print_r($acct, true));
        // kamu bisa seragamkan payload sesi sesuai kebutuhan modul
        /* $payload = [
            'id'    => $acct['id'] ?? $subjectId,
            'uuid'  => $acct['uuid'] ?? null,
            'email' => $acct[$cfg['email_field']] ?? $email,
            'name'  => (!empty($cfg['name_field']) ? ($acct[$cfg['name_field']] ?? $name) : $email),
            'aud'   => $cfg['subject_type'],
        ]; */
        
        session()->set([
            'auth' => [
                'guard'     => $aud,
                'id'        => $acct['id'],
                'uuid'      => $acct['uuid'],
                'fullname'  => $acct['fullname'],
                'level'     => $acct['level'] ?? null,
                'email'     => $acct['email'],
                'no_whatsapp' => $acct['no_whatsapp'] ?? null,
                'email_verified'=> true,
                'whatsapp_verified'=> false,
                'logged_in' => true,
                'logged_with'=> 'google',
            ]
        ]);


        //session()->set($sessKey, $payload);
        session()->regenerate(); // anti session fixation

        return redirect()->to(site_url($cfg['redirect']));
    }
}