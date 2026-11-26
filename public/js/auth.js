document.addEventListener('DOMContentLoaded', () => {
  // Tampilkan / sembunyikan kata sandi
  document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const input = document.getElementById(btn.dataset.togglePassword);
      if (!input) return;
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.setAttribute('aria-pressed', String(show));
      btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
  });

  // Status loading saat submit (cegah klik ganda)
  const forms = document.querySelectorAll('form[data-auth-form]');
  const reset = () => forms.forEach((form) => {
    delete form.dataset.submitting;
    const btn = form.querySelector('button[type="submit"]');
    if (!btn) return;
    btn.disabled = false;
    btn.classList.remove('is-loading');
    const text = btn.querySelector('.btn__text');
    if (text) text.textContent = text.dataset.label;
  });

  forms.forEach((form) => {
    form.addEventListener('submit', (e) => {
      if (form.dataset.submitting) { e.preventDefault(); return; }
      form.dataset.submitting = '1';
      const btn = form.querySelector('button[type="submit"]');
      if (!btn) return;
      setTimeout(() => {
        btn.disabled = true;
        btn.classList.add('is-loading');
        const text = btn.querySelector('.btn__text');
        if (text) text.textContent = 'Memproses...';
      }, 0);
    });
  });

  // Tombol "kembali" di browser bisa menampilkan halaman dari cache dengan tombol masih terkunci
  window.addEventListener('pageshow', (e) => { if (e.persisted) reset(); });
});