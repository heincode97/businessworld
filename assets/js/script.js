// main script
import { ddAjax } from './modules/utils.js';
import { initNavigation } from './modules/navigation.js';

jQuery(function ($) {
  'use strict';

  initNavigation($);

  // sample click event
  $('.js-toggle').on('click', function (e) {
    e.preventDefault();
    $(this).toggleClass('active');
  });

  // sample ddAjax call
  /*
  ddAjax('sample_action', { id: 123 })
    .done((res) => {
      console.log('ajax success:', res);
    })
    .fail((err) => {
      console.error('ajax error:', err);
    });
  */
});
