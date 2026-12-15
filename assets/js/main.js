document.addEventListener('DOMContentLoaded', function () {
  const nav = document.getElementById('mainNavbar');
  if (nav && nav.classList.contains('navbar-transparent')) {
    const onScroll = () => {
      if (window.scrollY > 40) {
        nav.classList.add('navbar-scrolled');
        nav.classList.remove('navbar-transparent');
      } else {
        nav.classList.remove('navbar-scrolled');
        nav.classList.add('navbar-transparent');
      }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }
});
