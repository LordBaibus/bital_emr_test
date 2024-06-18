import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';



// import '../adminlte/plugins/jquery/jquery';
// import '../adminlte/plugins/jquery-ui/jquery-ui';
// import '../adminlte/plugins/jquery-validation/jquery.validate';
// import '../adminlte/plugins/bootstrap/js/bootstrap.bundle';
// import '../adminlte/dist/js/adminlte';
// import '../adminlte/plugins/datatables/jquery.dataTables';
// import '../adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4';
// import '../adminlte/plugins/select2/js/select2.full';

// import Swal from 'sweetalert2';
// window.Swal = Swal;

// const Toast = Swal.mixin({
//     toast: true,
//     position: "top-end",
//     showConfirmButton: false,
//     timer: 3000,
//     timerProgressBar: true,
//     didOpen: (toast) => {
//         toast.onmouseenter = Swal.stopTimer;
//         toast.onmouseleave = Swal.resumeTimer;
//     }
// })

// window.Toast = Toast;