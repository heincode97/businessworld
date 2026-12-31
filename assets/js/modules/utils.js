const $ = window.jQuery;

// escape html helper
export const escapeHtml = (str) => {
  if (str === null || str === undefined) return '';
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
};

// debounce helper
export const debounce = (fn, delay) => {
  let timer = null;
  const debounced = function (...args) {
    clearTimeout(timer);
    timer = setTimeout(() => {
      fn.apply(this, args);
    }, delay);
  };
  debounced.cancel = () => {
    if (timer) {
      clearTimeout(timer);
      timer = null;
    }
  };
  return debounced;
};

// ajax wrapper
export const ddAjax = (action, data = {}) => {
  const config = window.themeConfig || {};
  const ajaxUrl = config.ajaxUrl || '/wp-admin/admin-ajax.php';

  return $.ajax({
    url: ajaxUrl,
    type: 'POST',
    data: $.extend({ nonce: config.nonce || '' }, data, { action }),
    dataType: 'json',
  });
};
