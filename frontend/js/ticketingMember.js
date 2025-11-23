import $ from 'jquery';
import Swal from 'sweetalert2';
import './common/jquery-bs5-bridge.js';
import 'datatables.net-bs5';

window.$ = window.jQuery = $;

// konstanta
const SITE_URL = window.App?.SITE_URL || (window.SITE_URL ?? '/');
const tblTicketing = $('#ticketingTable');
const R = {
    ticketingList: `${SITE_URL}ticketing/list`,
    ticketingDetail: `${SITE_URL}ticketing/detail`,
    ticketingDelete: `${SITE_URL}ticketing/delete`,
};