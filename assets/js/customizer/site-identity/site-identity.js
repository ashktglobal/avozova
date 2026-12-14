/**
 * File: assets/js/customizer/site-identity/site-identity.js
 */
/**
 * Site Identity Module JavaScript (Clean DOM Sanitization & Back Handler)
 */

( function( $ ) {
    $( document ).ready( function() {
        if ( typeof wp !== 'undefined' && wp.customize && wp.customize.section ) {

            wp.customize.section( 'avozova_site_title_logo_section', function( section ) {

                // जब भी यह सेक्शन खुले, इसका बैक बटन पूरी तरह साफ़ करके नया हैंडलर दें
                section.expanded.bind( function( isExpanded ) {
                    if ( isExpanded ) {
                        setTimeout( function() {
                            var $backBtn = section.container.find( '.customize-section-back' );
                            if ( $backBtn.length ) {
                                var oldBtn = $backBtn[0];
                                // पुराना एलिमेंट क्लोन करके सारे पुराने वर्डप्रेस इवेंट्स हमेशा के लिए हटा दिए
                                var newBtn = oldBtn.cloneNode( true );
                                oldBtn.parentNode.replaceChild( newBtn, oldBtn );

                                // अब इस नए और साफ़ बटन पर अपना सटीक नेविगेशन जोड़ें
                                newBtn.addEventListener( 'click', function( e ) {
                                    e.preventDefault();
                                    e.stopPropagation();
                                    e.stopImmediatePropagation();

                                    var parentSection = wp.customize.section( 'title_tagline' );
                                    if ( parentSection ) {
                                        parentSection.focus();
                                    }
                                }, true );
                            }
                        }, 50 );
                    }
                });

            });

        }
    });
} )( jQuery );