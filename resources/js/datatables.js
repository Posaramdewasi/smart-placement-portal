import DataTable from 'datatables.net-bs5';
import 'datatables.net-bs5/css/dataTables.bootstrap5.min.css';

window.initDataTable = function (selector, options = {}) {
    const table = document.querySelector(selector);

    if (! table) {
        return null;
    }

    return new DataTable(table, {
        paging: false,
        searching: false,
        info: false,
        lengthChange: false,
        order: [[1, 'asc']],
        columnDefs: [
            { orderable: false, targets: -1 },
        ],
        ...options,
    });
};

export default DataTable;
