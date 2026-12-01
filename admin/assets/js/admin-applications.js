jQuery(document).ready(function($) {
    'use strict';

    // DataTables সেটআপ (আগের মতোই)
    var $table = $('#rrp-applications-table');
    if ($table.length) {
        $table.DataTable({
            order: [[0, 'desc']], 
            columnDefs: [
                { orderable: false, targets: -1 } 
            ],
            responsive: true
        });
    }
    
    // -------------------------------------------------------
    // ১. PDF Generation Logic (With Generating Popup)
    // -------------------------------------------------------
    $(document).on('click', '.rrp-generate-pdf', function(e) {
        e.preventDefault();
        var $button = $(this);
        var applicantId = $button.data('id');
        
        // ** Generating পপআপ দেখানো **
        Swal.fire({
            title: 'Generating PDF...',
            text: 'Please wait while the document is being created.',
            icon: 'info',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading(); // লোডিং স্পিনার চালু
            }
        });

        $.ajax({
            url: rrp_admin_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'rrp_generate_application_pdf',
                security: rrp_admin_ajax.nonce,
                applicant_id: applicantId
            },
            success: function(response) {
                // সফল হলে লোডিং পপআপ বন্ধ করা
                
                if (response.success && response.data.pdf_url) {
                    Swal.close(); // পপআপ বন্ধ
                    // নতুন ট্যাবে PDF ওপেন করা
                    window.open(response.data.pdf_url, '_blank');
                } else {
                    // এরর হলে জানানো
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.data.message || 'PDF generation failed.'
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Server Error',
                    text: 'Could not connect to the server.'
                });
            }
        });
    });


    // -------------------------------------------------------
    // ২. Status Change Logic (SweetAlert Select)
    // -------------------------------------------------------
    $(document).on('click', '.rrp-change-status', function(e) {
        e.preventDefault();
        var applicantId = $(this).data('id');
        var currentStatus = $(this).data('current');

        Swal.fire({
            title: 'Update Status',
            input: 'select',
            inputOptions: {
                'Applied': 'Applied',
                'Interview': 'Interview',
                'Shortlisted': 'Shortlisted',
                'Hired': 'Hired',
                'Rejected': 'Rejected'
            },
            inputValue: currentStatus,
            showCancelButton: true,
            confirmButtonText: 'Update',
            showLoaderOnConfirm: true,
            preConfirm: (status) => {
                return $.ajax({
                    url: rrp_admin_ajax.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'rrp_update_application_status',
                        security: rrp_admin_ajax.nonce,
                        applicant_id: applicantId,
                        status: status
                    },
                    dataType: 'json'
                }).then(response => {
                    if (!response.success) {
                        throw new Error(response.data.message);
                    }
                    return response;
                }).catch(error => {
                    Swal.showValidationMessage(`Request failed: ${error}`);
                });
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({ icon: 'success', title: 'Updated!', timer: 1500, showConfirmButton: false });
                
                var newStatus = result.value.data.status;
                var $row = $('#rrp-row-' + applicantId);
                
                // ব্যাজ আপডেট করা
                var $badge = $row.find('.rrp-status-badge');
                $badge.text(newStatus);
                
                // ক্লাস পরিবর্তন করে রঙ আপডেট করা (CSS এর ওপর ভিত্তি করে)
                $badge.removeClass(function(index, className) {
                    return (className.match(/(^|\s)rrp-status-\S+/g) || []).join(' ');
                }).addClass('rrp-status-' + newStatus.toLowerCase());

                // বাটন ডেটা আপডেট
                $row.find('.rrp-change-status').data('current', newStatus);
            }
        });
    });

});