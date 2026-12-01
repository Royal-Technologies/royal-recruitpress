jQuery(document).ready(function($) {

    // -------------------------------------------------------------------
    // --- ১. Media Uploader Logic (Upload Logo) ---
    // -------------------------------------------------------------------
    // এটি সবার আগে রাখা হলো যাতে অন্য কোনো এরর থাকলেও এটি কাজ করে।
    
    var file_frame; // ফ্রেম ভেরিয়েবল

    $(document).on('click', '#royalrecruitpress-upload-logo-btn', function(e) {
        e.preventDefault();
        console.log('Upload Logo Button Clicked'); // ডিবাগিং মেসেজ

        // wp.media লোড হয়েছে কিনা চেক করা
        if ( typeof wp === 'undefined' || !wp.media ) {
            alert('Error: WordPress Media Library is not loaded.');
            return;
        }

        // যদি ফ্রেম আগে থেকেই তৈরি থাকে, তবে সেটি ওপেন করা
        if ( file_frame ) {
            file_frame.open();
            return;
        }

        // নতুন মিডিয়া ফ্রেম তৈরি করা
        file_frame = wp.media({
            title: 'Select Company Logo',
            button: {
                text: 'Use this logo'
            },
            multiple: false  // একটি মাত্র ফাইল সিলেক্ট করা যাবে
        });

        // যখন ফাইল সিলেক্ট করা হবে
        file_frame.on( 'select', function() {
            var attachment = file_frame.state().get('selection').first().toJSON();
            
            // ইনপুট ফিল্ডে URL বসানো
            $('#royalrecruitpress-logo').val(attachment.url);
            
            // প্রিভিউ ইমেজ আপডেট করা এবং দেখানো
            $('#royalrecruitpress-logo-preview').attr('src', attachment.url).css('display', 'block');
            
            console.log('Logo Selected: ' + attachment.url);
        });

        // ফ্রেম ওপেন করা
        file_frame.open();
    });


    // -------------------------------------------------------------------
    // --- ২. সেটিংস সেভ এবং ট্যাব লজিক ---
    // -------------------------------------------------------------------

    // SweetAlert লাইব্রেরি লোড হয়েছে কিনা চেক করা
    if (typeof Swal === 'undefined') {
        console.error('SweetAlert2 library is not loaded.');
        // এখানে return দেওয়া হলো না যাতে নিচের কোডগুলো অন্তত চলার চেষ্টা করে
    }

    // --- AJAX Form Submission Handler ---
    $('#rrp-save-settings-btn-bottom').closest('form').on('submit', function(e) {
        e.preventDefault(); 
        
        var $form = $(this);
        var $btn = $('#rrp-save-settings-btn-bottom');
        
        $btn.prop('disabled', true);

        // পপআপ দেখানো (যদি Swal থাকে)
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Saving...',
                text: 'Please wait while your settings are being saved.',
                icon: 'info',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => { Swal.showLoading(); }
            });
        }

        var settings_data = $form.serialize();

        $.post(rrp_ajax_object.ajax_url, {
            action: rrp_ajax_object.action,
            _wpnonce: rrp_ajax_object.nonce,
            settings_data: settings_data
        }, function(response) {
            
            $btn.prop('disabled', false);

            if (response.success) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Settings Saved!',
                        text: 'Your settings have been saved successfully.',
                        timer: 2000, 
                        showConfirmButton: false
                    });
                } else {
                    alert('Settings Saved!');
                }
                $('.updated, .notice-success, .notice-error, .error').hide();
            } else {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.data.message || 'An unexpected error occurred.',
                    });
                } else {
                    alert('Error: ' + response.data.message);
                }
            }
        });
    });


    // --- Local Tab Switching Logic ---
    $('.nav-tab-wrapper a').on('click', function(e) {
        var $clickedTab = $(this);
        var url = $clickedTab.attr('href');
        var tabSlugMatch = url.match(/tab=([^&]*)/);
        
        if (tabSlugMatch) {
            e.preventDefault();
            
            var targetTab = tabSlugMatch[1]; // যেমন: 'general'
            var $targetContent = $('#rrp-tab-content-' + targetTab); 

            // ১. ট্যাব হাইলাইট আপডেট
            $('.nav-tab-wrapper a').removeClass('nav-tab-active');
            $clickedTab.addClass('nav-tab-active');

            // ২. কন্টেন্ট আপডেট
            $('.rrp-tab-content').addClass('rrp-tab-content-hidden').removeClass('rrp-tab-content-active');
            
            if ($targetContent.length) {
                $targetContent.removeClass('rrp-tab-content-hidden').addClass('rrp-tab-content-active');
            }

            if (targetTab === 'about' || targetTab === 'shortcodes') {
                $('.rrp-settings-submit-wrap').hide();
            } else {
                $('.rrp-settings-submit-wrap').show();
            }

            // ৩. URL আপডেট
            if (history.replaceState) {
                history.replaceState(null, null, url);
            }
        }
    });

});