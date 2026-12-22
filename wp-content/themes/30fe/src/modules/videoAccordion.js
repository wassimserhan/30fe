// Video accordion on single expertise pages.
// Panels open on hover (like the homepage accordion) or click. Hover is ignored while a
// video is playing, so moving the mouse across the tabs doesn't interrupt it.
const hoverLayout = window.matchMedia('(hover: hover) and (min-width: 1025px)');

document.querySelectorAll('.video-accordion').forEach(accordion => {
  const items = [...accordion.querySelectorAll('.video-accordion__item')];

  const isPlaying = () =>
    !!accordion.querySelector('iframe') ||
    [...accordion.querySelectorAll('video')].some(video => !video.paused && !video.ended);

  const stop = item => {
    item.querySelector('video')?.pause();
    item.querySelector('iframe')?.remove();
    item.querySelector('.video-accordion__play')?.removeAttribute('hidden');
  };

  const open = item => {
    if (item.classList.contains('active')) return;
    items.forEach(other => {
      const active = other === item;
      if (!active) stop(other);
      other.classList.toggle('active', active);
      other.querySelector('.video-accordion__tab').setAttribute('aria-expanded', active);
    });
  };

  items.forEach(item => {
    item.querySelector('.video-accordion__tab').addEventListener('click', () => open(item));

    item.addEventListener('mouseenter', () => {
      if (hoverLayout.matches && !isPlaying()) open(item);
    });

    // YouTube / Vimeo players only load once play is pressed
    const play = item.querySelector('.video-accordion__play');
    play?.addEventListener('click', () => {
      const iframe = document.createElement('iframe');
      iframe.src = play.dataset.embed;
      iframe.title = play.dataset.title;
      iframe.allow = 'autoplay; fullscreen; picture-in-picture; encrypted-media';
      iframe.allowFullscreen = true;
      iframe.referrerPolicy = 'strict-origin-when-cross-origin';
      play.hidden = true;
      play.after(iframe);
      iframe.focus();
    });
  });
});
