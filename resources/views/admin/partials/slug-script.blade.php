<script>
(() => {
  const src = document.querySelector('[data-slug-src]'), slug = document.querySelector('[data-slug]');
  if (!src || !slug) return;
  let touched = !!slug.value;
  slug.addEventListener('input', () => touched = true);
  src.addEventListener('input', () => { if (!touched) slug.value = src.value.toLowerCase().normalize('NFKD').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, ''); });
})();
</script>
