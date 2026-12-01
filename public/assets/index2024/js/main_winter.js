/* Winter snow: white falling flakes, no snow plow */
(function () {
  if (!document.documentElement.classList.contains('winter') || !window.Snow) return;
  new Snow({ iconColor: '#fff', showSnowBalls: false });
})();
