document.querySelectorAll('.role-btn').forEach((btn) => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.role-btn').forEach((item) => item.classList.remove('active'));
    btn.classList.add('active');
  });
});

document.querySelectorAll('[data-filter]').forEach((filter) => {
  filter.addEventListener('click', () => {
    const target = filter.getAttribute('data-filter-target');
    const value = filter.getAttribute('data-filter');
    document.querySelectorAll(target).forEach((card) => {
      const match = value === 'all' || card.dataset.category === value;
      card.classList.toggle('d-none', !match);
    });
  });
});

const demoUsername = document.getElementById('demo-username');
const demoPassword = document.getElementById('demo-password');
const togglePassword = document.getElementById('toggle-password');

if (demoUsername && demoPassword) {
  const passwordMap = {
    admin: 'admin123',
    cashier: 'cashier123',
    kitchen: 'kitchen123',
    customer: 'customer123'
  };

  demoUsername.addEventListener('change', () => {
    demoPassword.value = passwordMap[demoUsername.value] || '';
  });

  document.querySelectorAll('.demo-fill').forEach((btn) => {
    btn.addEventListener('click', () => {
      const user = btn.dataset.user || '';
      const pass = btn.dataset.pass || '';
      demoUsername.value = user;
      demoPassword.value = pass;
    });
  });

  if (togglePassword) {
    togglePassword.addEventListener('click', () => {
      const isText = demoPassword.getAttribute('type') === 'text';
      demoPassword.setAttribute('type', isText ? 'password' : 'text');
      togglePassword.innerHTML = isText ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
    });
  }

  if (!demoPassword.value) {
    demoPassword.value = passwordMap[demoUsername.value] || '';
  }
}
