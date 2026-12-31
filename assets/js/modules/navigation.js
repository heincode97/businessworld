// minimal jquery navigation
export const initNavigation = ($) => {
  const $nav = $('.dd-nav');
  const $burger = $('.dd-nav-burger');
  const $overlay = $('.dd-nav-overlay');
  const $body = $('body');
  const desktopBp = 992;

  if (!$nav.length) return;

  $nav.find('.menu-item-has-children > a').after(
    '<button type="button" class="dd-nav__toggle" aria-expanded="false" aria-label="Toggle submenu"></button>'
  );

  const closeDrawer = () => {
    $nav.removeClass('is-open');
    $burger.removeClass('is-open').attr('aria-expanded', 'false');
    $overlay.removeClass('is-open');
    $body.removeClass('is-nav-open');
  };

  $burger.on('click', () => {
    const isOpen = !$nav.hasClass('is-open');
    $nav.toggleClass('is-open', isOpen);
    $burger.toggleClass('is-open', isOpen).attr('aria-expanded', String(isOpen));
    $overlay.toggleClass('is-open', isOpen);
    $body.toggleClass('is-nav-open', isOpen);
  });

  $overlay.on('click', closeDrawer);

  $(document).on('keydown', (e) => {
    if (e.key === 'Escape') closeDrawer();
  });

  // mobile accordion toggles
  $nav.on('click', '.dd-nav__toggle, .menu-item-has-children > a', function (e) {
    if (window.innerWidth >= desktopBp) return;

    const $target = $(this);
    if ($target.is('a')) {
      const href = $.trim($target.attr('href') || '');
      if (href && href !== '#' && !href.toLowerCase().startsWith('javascript:')) return;
    }

    e.preventDefault();
    const $item = $target.closest('.menu-item-has-children');
    const isOpen = !$item.hasClass('is-open');

    $item
      .toggleClass('is-open', isOpen)
      .children('.dd-nav__toggle')
      .attr('aria-expanded', String(isOpen));

    $item.children('.sub-menu').stop(true, true).slideToggle(220);

    $item
      .siblings('.is-open')
      .removeClass('is-open')
      .children('.dd-nav__toggle')
      .attr('aria-expanded', 'false')
      .end()
      .children('.sub-menu')
      .stop(true, true)
      .slideUp(220);
  });

  // clear mobile state when switching back to desktop
  $(window).on('resize', () => {
    if (window.innerWidth >= desktopBp) {
      closeDrawer();
      $nav
        .find('.menu-item-has-children')
        .removeClass('is-open')
        .children('.dd-nav__toggle')
        .attr('aria-expanded', 'false');
      $nav.find('.sub-menu').removeAttr('style');
    }
  });
};
