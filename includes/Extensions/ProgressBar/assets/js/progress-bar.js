jQuery(window).on('elementor/frontend/init', function() {
    
    elementor.settings.page.addChangeCallback('easyel_enable_progress', function(newValue) {
        if (newValue === 'yes') {
           
            elementor.reloadPreview();
        } else {
          
            jQuery('#easyel-reading-progress-bar').hide();
        }
    });

  
    elementor.settings.page.addChangeCallback('easyel_progress_position', function(newValue) {
        let $bar = jQuery('#easyel-reading-progress-bar');
        if(newValue === 'bottom') {
            $bar.css({ 'top': 'auto', 'bottom': '0' });
        } else {
            $bar.css({ 'top': '0', 'bottom': 'auto' });
        }
    });

    
    elementor.settings.page.addChangeCallback('easyel_progress_color', function(newValue) {
        
        let styleTag = jQuery('#easyel-progress-dynamic-style');
        if(!styleTag.length) {
            jQuery('head').append('<style id="easyel-progress-dynamic-style"></style>');
            styleTag = jQuery('#easyel-progress-dynamic-style');
        }
        styleTag.text(`
            #easyel-reading-progress-bar::-webkit-progress-value { background-color: ${newValue} !important; }
            #easyel-reading-progress-bar::-moz-progress-bar { background-color: ${newValue} !important; }
        `);
    });

    elementor.settings.page.addChangeCallback('easyel_progress_height', function(newValue) {
        let $bar = jQuery('#easyel-reading-progress-bar');
        if(newValue && newValue.size) {
            $bar.css('height', newValue.size + 'px');
        }
    });
});