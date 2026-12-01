jQuery(document).ready(function($) {
    console.log('RRP Public Form Script Loaded');

    /**
     * ============================================================
     * 1. INITIALIZATION (Auto Load 1 Row for Visible Sections)
     * ============================================================
     */
    $('.rrp-repeatable-section').each(function() {
        var $section = $(this);
        if ($section.is(':visible')) {
            // সামান্য দেরি করে ট্রিগার করা যাতে টেম্পলেট রেডি থাকে
            setTimeout(function() {
                // যদি কোনো রো না থাকে তবেই নতুন রো যোগ করবে
                if ($section.find('.rrp-repeatable-row').length === 0) {
                    $section.find('.rrp-add-row').trigger('click');
                }
            }, 100);
        }
    });

    /**
     * ============================================================
     * 2. REPEATER FUNCTIONALITY (Add/Remove Rows)
     * ============================================================
     */

    // --- Add Row ---
    $(document).on('click', '.rrp-add-row', function(e) {
        e.preventDefault();
        
        var section = $(this).data('section');
        var $container = $('#rrp-' + section + '-container');
        var $placeholder = $('#rrp-' + section + '-placeholder');
        var templateId = 'rrp-template-' + section;
        var $template = $('#' + templateId);

        if ($template.length === 0) {
            console.error('Template not found: ' + templateId);
            return;
        }

        var templateHtml = $template.html();
        var uniqueIndex = Date.now() + Math.floor(Math.random() * 1000); 
        var rowCount = $container.find('.rrp-repeatable-row').length + 1;

        var newRowHtml = templateHtml
            .replace(/__INDEX__/g, uniqueIndex)
            .replace(/__ROW_NUMBER__/g, rowCount);

        if ($placeholder.length) {
            $placeholder.hide();
        }

        var $newRow = $(newRowHtml).hide();
        $container.append($newRow);
        $newRow.slideDown(300);
    });

    // --- Remove Row (Updated with SweetAlert) ---
    $(document).on('click', '.rrp-remove-row', function(e) {
        e.preventDefault();
        
        var $row = $(this).closest('.rrp-repeatable-row');
        var $container = $row.parent();
        var $fieldset = $container.closest('.rrp-repeatable-section');
        var section = $container.attr('id').replace('rrp-', '').replace('-container', '');
        
        // ১. ম্যান্ডেটরি চেক (কমপক্ষে ১টি রো থাকতে হবে)
        var isRequired = $fieldset.hasClass('rrp-section-required');
        var totalRows = $container.find('.rrp-repeatable-row').length;

        if (isRequired && totalRows <= 1) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Cannot Remove',
                    text: 'This section is mandatory. You must keep at least one entry.',
                });
            } else {
                alert('This section is mandatory. You must keep at least one entry.');
            }
            return;
        }

        // ২. কনফার্মেশন (SweetAlert দিয়ে)
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Are you sure?',
                text: "You want to remove this entry?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, remove it!'
            }).then((result) => {
                // ইউজার 'Yes' দিলে এই ব্লকের কাজ হবে
                if (result.isConfirmed) {
                    performRemoveRow($row, $container, section);
                }
            });
        } else {
            // ফলব্যাক: যদি কোনো কারণে SweetAlert লোড না হয়
            if (confirm('Are you sure you want to remove this entry?')) {
                performRemoveRow($row, $container, section);
            }
        }
    });

    // রো ডিলিট করার আসল ফাংশন (কোড ডুপ্লিকেশন কমানোর জন্য আলাদা করা হয়েছে)
    function performRemoveRow($row, $container, section) {
        $row.slideUp(300, function() {
            $(this).remove();
            
            if ($container.find('.rrp-repeatable-row').length === 0) {
                $('#rrp-' + section + '-placeholder').fadeIn();
            } else {
                // রো নম্বর পুনরায় সাজানো
                $container.find('.rrp-repeatable-row').each(function(index) {
                    $(this).find('.rrp-row-number').text(index + 1);
                });
            }
        });
    }


    /**
     * ============================================================
     * 3. FILE UPLOAD HANDLERS (Preview & Validation)
     * ============================================================
     */

    // --- Image Preview ---
    $(document).on('change', '#rrp-field-photo_upload', function(e) {
        var file = e.target.files[0];
        var $previewContainer = $('#rrp-photo-preview-container');
        var $previewImg = $('#rrp-photo-preview-img');

        if ($previewContainer.length === 0) {
            $(this).after(`
                <div id="rrp-photo-preview-container" style="display:none; margin-top:10px;">
                    <img id="rrp-photo-preview-img" style="width:200px; height:200px; object-fit:cover; border:2px solid #ddd; padding:2px; border-radius:4px;">
                    <p class="description" style="font-size:12px; color:#666;">Preview (200x200)</p>
                </div>
            `);
            $previewContainer = $('#rrp-photo-preview-container');
            $previewImg = $('#rrp-photo-preview-img');
        } else {
            // স্টাইল নিশ্চিত করা
            $previewImg.css({
                'width': '200px',
                'height': '200px',
                'object-fit': 'cover'
            });
        }

        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $previewImg.attr('src', e.target.result);
                $previewContainer.slideDown();
            }
            reader.readAsDataURL(file);
        } else {
            $previewContainer.hide();
        }
    });

    // --- File Size Validation ---
    $(document).on('change', '.rrp-file-input', function() {
        var $form = $('#rrp-application-form');
        var maxSize = parseInt($form.data('max-size')) || (5 * 1024 * 1024); 
        var file = this.files[0];

        if (file && file.size > maxSize) {
            var limitMB = (maxSize / (1024 * 1024)).toFixed(0);
            
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'File too large',
                    text: 'File size must be less than ' + limitMB + 'MB.',
                });
            } else {
                alert('File too large. Max size is ' + limitMB + 'MB.');
            }
            
            $(this).val(''); 
            $('#rrp-photo-preview-container').hide();
        }
    });


    /**
     * ============================================================
     * 4. FORM SUBMISSION (AJAX)
     * ============================================================
     */
    $('#rrp-application-form').on('submit', function(e) {
        e.preventDefault();

        var $form = $(this);
        var $btn = $form.find('button[type="submit"]');
        var originalBtnText = $btn.text();
        var formData = new FormData(this);

        $btn.prop('disabled', true).text('Processing...');

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Submitting...',
                text: 'Please wait while we process your application.',
                icon: 'info',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => { Swal.showLoading(); }
            });
        }

        $.ajax({
            url: rrp_public_ajax.ajax_url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.data.message,
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            if (response.data.redirect_url) {
                                window.location.href = response.data.redirect_url;
                            } else {
                                window.location.reload();
                            }
                        });
                    } else {
                        alert(response.data.message);
                        window.location.reload();
                    }
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'error', title: 'Error', text: response.data.message });
                    } else {
                        alert(response.data.message);
                    }
                    $btn.prop('disabled', false).text(originalBtnText);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'error', title: 'Connection Error', text: 'Could not connect to the server.' });
                } else {
                    alert('Connection failed.');
                }
                $btn.prop('disabled', false).text(originalBtnText);
            }
        });
    });

});