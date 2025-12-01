const videos = {
  video01: "https://www.youtube.com/embed/XYvpUrI57Cg?start=4&autoplay=1&mute=1&controls=0&showinfo=0&rel=0&modestbranding=1&fs=0",
  video02: "https://www.youtube.com/embed/jLZkaH7P1r0?start=5&autoplay=1&mute=1&controls=0&showinfo=0&rel=0&modestbranding=1&fs=0",
  video03: "https://www.youtube.com/embed/mOpTsT2dBME?autoplay=1&mute=1&controls=0&showinfo=0&rel=0&modestbranding=1&fs=0",
  video04: "https://www.youtube.com/embed/JGZ2JRxQInU?start=47&autoplay=1&mute=1&controls=0&showinfo=0&rel=0&modestbranding=1&fs=0"
};

document.querySelectorAll('.box_magic').forEach(box => {
  const img = box.querySelector('.boximg');
  const playBtn = box.querySelector('.btn_play');

  box.addEventListener('mouseenter', () => {
    const videoClass = [...box.classList].find(c => videos[c]);
    if (!videoClass) return;

    const iframe = document.createElement('iframe');
    iframe.src = videos[videoClass];
    iframe.allow = "autoplay; encrypted-media";
    iframe.classList.add('ytframe');

    img.style.display = 'none';
    playBtn.classList.add('aberta');
    box.appendChild(iframe);
  });

  box.addEventListener('mouseleave', () => {
    const iframe = box.querySelector('.ytframe');
    if (iframe) iframe.remove();
    img.style.display = 'block';
    playBtn.style.display = 'block';
  });
});