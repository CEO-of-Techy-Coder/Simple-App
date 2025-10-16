// Ripple effect helper
addEventListener('click', (e) => {
  const target = e.target.closest('.ripple');
  if (!target) return;
  const rect = target.getBoundingClientRect();
  target.style.setProperty('--x', `${e.clientX - rect.left}px`);
  target.style.setProperty('--y', `${e.clientY - rect.top}px`);
});
