/**
 * Library Management System - Custom JavaScript
 */

$(document).ready(function() {
    // Initialize DataTables
    if ($('.data-table').length > 0) {
        $('.data-table').each(function() {
            var $table = $(this);
            var $thead = $table.find('thead tr');
            var $tbody = $table.find('tbody tr');
            
            // Get header count
            var headerCount = $thead.find('th').length;
            
            // Check first row in tbody for colspan
            var firstRow = $tbody.first();
            var hasColspan = firstRow.find('td[colspan]').length > 0;
            
            // Only initialize DataTables if:
            // 1. Table has headers
            // 2. First row doesn't have colspan (meaning it has actual data)
            if (headerCount > 0 && !hasColspan) {
                try {
                    $table.DataTable({
                        "pageLength": 10,
                        "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                        "language": {
                            "lengthMenu": "Show _MENU_ entries",
                            "search": "Search:",
                            "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                            "infoEmpty": "No entries available",
                            "infoFiltered": "(filtered from _MAX_ total entries)",
                            "paginate": {
                                "first": "First",
                                "last": "Last",
                                "next": "Next",
                                "previous": "Previous"
                            }
                        },
                        "responsive": true,
                        "order": [[0, 'asc']],
                        "columnDefs": [
                            { "orderable": false, "targets": -1 } // Disable sorting on last column (Actions)
                        ]
                    });
                } catch (e) {
                    console.warn('DataTables initialization error for table:', $table.attr('id'), e);
                    // Table will display without DataTables features
                }
            }
        });
    }

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);

    // Confirm delete
    $('.btn-delete').on('click', function(e) {
        if (!confirm('Are you sure you want to delete this record? This action cannot be undone.')) {
            e.preventDefault();
        }
    });

    // Form validation
    $('form[data-validation="true"]').on('submit', function(e) {
        let isValid = true;
        
        $(this).find('input[required], select[required], textarea[required]').each(function() {
            if (!$(this).val()) {
                isValid = false;
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Please fill in all required fields.');
        }
    });

    // Remove validation error on input
    $('input, select, textarea').on('input change', function() {
        $(this).removeClass('is-invalid');
    });

    // Number formatting (Indonesian Rupiah)
    $('.currency').each(function() {
        let value = $(this).text();
        if (value && !isNaN(value)) {
            $(this).text('Rp ' + parseFloat(value).toLocaleString('id-ID'));
        }
    });

    // Tooltip initialization
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Popover initialization
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Print functionality
    $('.btn-print').on('click', function() {
        window.print();
    });

    // Export to CSV
    $('.btn-export-csv').on('click', function() {
        let table = $(this).closest('.card').find('table');
        exportTableToCSV(table, 'export.csv');
    });

    // Search functionality
    $('#searchInput').on('keyup', function() {
        let value = $(this).val().toLowerCase();
        $('#dataTable tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

    // Member code auto-generation
    $('#generateMemberCode').on('click', function() {
        let timestamp = Date.now().toString().slice(-6);
        let code = 'MEM' + timestamp;
        $('#member_code').val(code);
    });

    // ISBN validation
    $('#isbn').on('blur', function() {
        let isbn = $(this).val().replace(/[^0-9X]/gi, '');
        if (isbn.length !== 10 && isbn.length !== 13) {
            $(this).addClass('is-invalid');
            $(this).next('.invalid-feedback').text('ISBN must be 10 or 13 characters');
        } else {
            $(this).removeClass('is-invalid');
        }
    });

    // Calculate due date (14 days from loan date)
    $('#loan_date').on('change', function() {
        let loanDate = new Date($(this).val());
        loanDate.setDate(loanDate.getDate() + 14);
        let dueDate = loanDate.toISOString().split('T')[0];
        $('#due_date').val(dueDate);
    });

    // Calculate fine amount
    $('#return_date, #due_date').on('change', function() {
        let dueDate = new Date($('#due_date').val());
        let returnDate = new Date($('#return_date').val());
        
        if (returnDate > dueDate) {
            let diffTime = Math.abs(returnDate - dueDate);
            let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            let fine = diffDays * 5000; // 5000 per day
            $('#fine_amount').val(fine);
        } else {
            $('#fine_amount').val(0);
        }
    });

    // Book availability check
    $('#book_id').on('change', function() {
        let bookId = $(this).val();
        if (bookId) {
            $.ajax({
                url: '../api/check_availability.php',
                method: 'POST',
                data: { book_id: bookId },
                success: function(response) {
                    let data = JSON.parse(response);
                    if (data.available_quantity <= 0) {
                        alert('This book is currently not available.');
                        $('#book_id').val('');
                    } else {
                        $('#available_quantity').text('Available: ' + data.available_quantity);
                    }
                }
            });
        }
    });

    // Member status check
    $('#member_id').on('change', function() {
        let memberId = $(this).val();
        if (memberId) {
            $.ajax({
                url: '../api/check_member_status.php',
                method: 'POST',
                data: { member_id: memberId },
                success: function(response) {
                    let data = JSON.parse(response);
                    if (data.status !== 'active') {
                        alert('This member is not active. Status: ' + data.status);
                        $('#member_id').val('');
                    } else {
                        $('#member_info').html('<small class="text-success">Member is active</small>');
                    }
                }
            });
        }
    });
});

/**
 * Export table to CSV
 */
function exportTableToCSV(table, filename) {
    let csv = [];
    let rows = table.find('tr');
    
    for (let i = 0; i < rows.length; i++) {
        let row = [], cols = $(rows[i]).find('td, th');
        
        for (let j = 0; j < cols.length - 1; j++) { // Skip action column
            let data = $(cols[j]).text().replace(/"/g, '""');
            row.push('"' + data + '"');
        }
        
        csv.push(row.join(','));
    }
    
    downloadCSV(csv.join('\n'), filename);
}

/**
 * Download CSV file
 */
function downloadCSV(csv, filename) {
    let csvFile = new Blob([csv], { type: 'text/csv' });
    let downloadLink = document.createElement('a');
    
    downloadLink.download = filename;
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = 'none';
    
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}

/**
 * Show loading spinner
 */
function showLoading() {
    let spinner = '<div class="spinner-overlay"><div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status"><span class="visually-hidden">Loading...</span></div></div>';
    $('body').append(spinner);
}

/**
 * Hide loading spinner
 */
function hideLoading() {
    $('.spinner-overlay').remove();
}

/**
 * Format number as Indonesian Rupiah
 */
function formatRupiah(amount) {
    return 'Rp ' + parseFloat(amount).toLocaleString('id-ID');
}

/**
 * Format date to Indonesian format
 */
function formatDate(date) {
    let d = new Date(date);
    let months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    return d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear();
}



