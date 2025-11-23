// vite.config.js
import { defineConfig } from 'vite';
import liveReload from 'vite-plugin-live-reload';

export default defineConfig({
    plugins: [
        // Pantau perubahan file di folder App CodeIgniter
        liveReload('../app/**'),
    ],

    // Tentukan root untuk file source frontend Anda
    root: 'frontend',
    build: {
        // Tentukan direktori output build, relatif terhadap 'root'
        outDir: '../public/build',
        emptyOutDir: true,
        // Hasilkan manifest file untuk integrasi dengan backend
        manifest: true,
        rollupOptions: {
            // Tentukan entry point (file utama) untuk aset Anda
            input: {
                userAccount: 'frontend/js/userAccount.js',
                app: 'frontend/js/app.js',
                appDashboard: 'frontend/js/appDashboard.js',
                appConfiguration: 'frontend/js/appConfiguration.js',
                dashboardAdmin: 'frontend/js/dashboardAdmin.js',
                dashboard: 'frontend/js/dashboard.js',
                dashboardMember: 'frontend/js/dashboardMember.js',
                dataEvent: 'frontend/js/dataEvent.js',
                daftarEvent: 'frontend/js/daftarEvent.js',
                dataPeserta: 'frontend/js/dataPeserta.js',
                dataPsikolog: 'frontend/js/dataPsikolog.js',
                dataTest: 'frontend/js/dataTest.js',
                jenisForm: 'frontend/js/jenisForm.js',
                login: 'frontend/js/login.js', // Contoh entry point untuk halaman login
                loginAdmin: 'frontend/js/loginAdmin.js',
                loginMember: 'frontend/js/loginMember.js',
                masterData: 'frontend/js/masterData.js',

                pesanMember: 'frontend/js/pesanMember.js',
                pesanUser: 'frontend/js/pesanUser.js',
                pesanClient: 'frontend/js/pesanClient.js',
                pesanEmail: 'frontend/js/pesanEmail.js',

                profileMember: 'frontend/js/profileMember.js',
                profileUser: 'frontend/js/profileUser.js',
                profileClient: 'frontend/js/profileClient.js',
                task: 'frontend/js/task.js',

                //form

                formBiodata1: 'frontend/js/forms/formBiodata1.js',
                formBiodata1a: 'frontend/js/forms/formBiodata1a.js',
                formBiodata2: 'frontend/js/forms/formBiodata2.js',
                formBiodata3: 'frontend/js/forms/formBiodata3.js',
                formBiodata4: 'frontend/js/forms/formBiodata4.js',
                formBiodata5: 'frontend/js/forms/formBiodata5.js',
                formBiodata6: 'frontend/js/forms/formBiodata6.js',

                formBiodata1_preview: 'frontend/js/forms/formBiodata1_preview.js',
                formBiodata1a_preview: 'frontend/js/forms/formBiodata1a_preview.js',
                formBiodata2_preview: 'frontend/js/forms/formBiodata2_preview.js',
                formBiodata3_preview: 'frontend/js/forms/formBiodata3_preview.js',
                formBiodata4_preview: 'frontend/js/forms/formBiodata4_preview.js',
                formBiodata5_preview: 'frontend/js/forms/formBiodata5_preview.js',
                formBiodata6_preview: 'frontend/js/forms/formBiodata6_preview.js',

            },
        },
    },
    server: {
        // Konfigurasi server development Vite
        strictPort: true,
        port: 5174, // Port standar Vite
    }
});