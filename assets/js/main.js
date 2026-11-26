/**
 * Interacciones globales Mobile-First — La Piedrera
 * - Menú móvil accesible
 * - Filtrado instantáneo por categoría en bloques de Catálogo
 * - Modal <dialog> de ficha técnica + preselección de material hacia el formulario de cotización
 */
document.addEventListener('DOMContentLoaded', () => {
  // 1. Menú de navegación móvil
  const mobileToggle = document.querySelector('.lp-mobile-toggle');
  const navLinks = document.getElementById('lp-navlinks');

  if (mobileToggle && navLinks) {
    mobileToggle.addEventListener('click', () => {
      const isOpen = navLinks.classList.toggle('open');
      mobileToggle.setAttribute('aria-expanded', String(isOpen));
    });

    navLinks.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        navLinks.classList.remove('open');
        mobileToggle.setAttribute('aria-expanded', 'false');
      });
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && navLinks.classList.contains('open')) {
        navLinks.classList.remove('open');
        mobileToggle.setAttribute('aria-expanded', 'false');
        mobileToggle.focus();
      }
    });
  }

  // 2. Filtros del Catálogo Rápido (soporta múltiples instancias de bloque en distintas páginas)
  document.querySelectorAll('[data-lp-catalog]').forEach((catalogSection) => {
    const filterButtons = catalogSection.querySelectorAll('[data-lp-filter]');
    const cards = catalogSection.querySelectorAll('[data-lp-cat]');

    filterButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const selected = btn.getAttribute('data-lp-filter');
        filterButtons.forEach((b) => b.classList.toggle('active', b === btn));

        cards.forEach((card) => {
          const cats = (card.getAttribute('data-lp-cat') || '').split('|');
          card.hidden = selected !== 'all' && !cats.includes(selected);
        });
      });
    });
  });

  // 3. Modal de Ficha de Producto (<dialog>) y conexión con el formulario de cotización
  document.querySelectorAll('[data-lp-detail-btn]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const section = btn.closest('[data-lp-catalog]');
      const modal = section ? section.querySelector('dialog.lp-modal') : document.querySelector('dialog.lp-modal');
      if (!modal) return;

      const titleEl = modal.querySelector('[data-lp-modal-title]');
      const bodyEl = modal.querySelector('[data-lp-modal-body]');
      const quoteBtn = modal.querySelector('[data-lp-modal-quote]');
      const pdfBtn = modal.querySelector('[data-lp-modal-pdf]');

      const title = btn.getAttribute('data-title') || '';
      const sku = btn.getAttribute('data-sku') || '';
      const price = btn.getAttribute('data-price') || '';
      const unit = btn.getAttribute('data-unit') || '/M2 IVA incluido';
      const format = btn.getAttribute('data-format') || '';
      const summary = btn.getAttribute('data-summary') || '';
      const categoryName = btn.getAttribute('data-cat-name') || '';
      const pdfUrl = btn.getAttribute('data-pdf') || '';

      if (titleEl) {
        titleEl.textContent = title;
      }

      if (bodyEl) {
        const parts = [];
        if (sku) parts.push(`Código: ${sku}`);
        if (format) parts.push(`Formato: ${format}`);
        if (price) parts.push(`Precio: ${price} ${unit}`);
        if (summary) parts.push(summary);
        bodyEl.textContent = parts.join(' · ');
      }

      if (quoteBtn) {
        quoteBtn.onclick = () => {
          modal.close();
          const materialSelect = document.querySelector('select[name="material"]');
          if (materialSelect && categoryName) {
            Array.from(materialSelect.options).forEach((opt) => {
              if (opt.value.toLowerCase() === categoryName.toLowerCase() || opt.text.toLowerCase() === categoryName.toLowerCase()) {
                materialSelect.value = opt.value;
              }
            });
          }
          const projectTextarea = document.querySelector('textarea[name="proyecto"]');
          if (projectTextarea && !projectTextarea.value.includes(title)) {
            projectTextarea.value = `Me interesa cotizar: ${title}${sku ? ' (' + sku + ')' : ''}.\n` + projectTextarea.value;
          }
        };
      }

      if (pdfBtn) {
        if (pdfUrl) {
          pdfBtn.href = pdfUrl;
          pdfBtn.hidden = false;
        } else {
          pdfBtn.removeAttribute('href');
          pdfBtn.hidden = true;
        }
      }

      modal.showModal();
    });
  });

  document.querySelectorAll('dialog.lp-modal').forEach((modal) => {
    modal.addEventListener('click', (e) => {
      const rect = modal.getBoundingClientRect();
      const clickedOutside =
        e.clientX < rect.left ||
        e.clientX > rect.right ||
        e.clientY < rect.top ||
        e.clientY > rect.bottom;
      if (clickedOutside) {
        modal.close();
      }
    });
  });
});
