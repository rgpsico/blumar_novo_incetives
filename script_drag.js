const slider = document.getElementById('container_drag');

if (slider) {
  let isDown = false;
  let startX;
  let scrollLeft;
  let velocity = 0;
  let momentumID;

  slider.addEventListener('mousedown', (e) => {
    // Allow clicks on interactive children (buttons/links) without starting drag
    if (e.target.closest('button, a')) {
      return;
    }
    isDown = true;
    slider.classList.add('active');
    startX = e.pageX;
    scrollLeft = slider.scrollLeft;
    velocity = 0;
    cancelAnimationFrame(momentumID);
  });

  slider.addEventListener('mouseleave', () => {
    if (isDown) stopDrag();
  });

  slider.addEventListener('mouseup', () => {
    if (isDown) stopDrag();
  });

  slider.addEventListener('mousemove', (e) => {
    if (!isDown) return;
    e.preventDefault();
    const x = e.pageX;
    const walk = (x - startX);
    const prevScroll = slider.scrollLeft;
    slider.scrollLeft = scrollLeft - walk;
    velocity = slider.scrollLeft - prevScroll;
  });

  function stopDrag() {
    isDown = false;
    slider.classList.remove('active');
    momentumScroll();
  }

  function momentumScroll() {
    slider.scrollLeft += velocity;
    velocity *= 0.95;
    if (Math.abs(velocity) > 0.5) {
      momentumID = requestAnimationFrame(momentumScroll);
    }
  }
}
