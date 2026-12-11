// Jam dan tanggal real-time BOOK NUSA (zona waktu Indonesia Barat).
(() => {
  const dateEl = document.getElementById('booknusa-date');
  const clockEl = document.getElementById('booknusa-clock');
  if (!dateEl || !clockEl) return;

  const dateFormatter = new Intl.DateTimeFormat('id-ID', {
    timeZone: 'Asia/Jakarta', weekday: 'long', day: '2-digit',
    month: 'long', year: 'numeric'
  });
  const timeFormatter = new Intl.DateTimeFormat('id-ID', {
    timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit',
    second: '2-digit', hourCycle: 'h23'
  });

  const updateClock = () => {
    const now = new Date();
    dateEl.textContent = dateFormatter.format(now);
    clockEl.textContent = timeFormatter.format(now);
  };
  updateClock();
  window.setInterval(updateClock, 1000);
})();
