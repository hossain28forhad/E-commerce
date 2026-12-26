import $ from 'jquery';
import Swal from 'sweetalert2';
import toastr from 'toastr';

import DataTable from 'datatables.net-dt';

DataTable.use($);

window.$ = $;
window.jQuery = $;
window.Swal = Swal;
window.toastr = toastr;
window.DataTable = DataTable;

toastr.options = {
    closeButton: true,
    progressBar: true,
    positionClass: 'toast-top-right',
    timeOut: 3000,
};

$(function () {
    window.dispatchEvent(new Event('jquery:ready'));
});
