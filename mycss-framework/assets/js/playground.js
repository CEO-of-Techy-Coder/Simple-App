const input = document.getElementById('playground-input');
const frame = document.getElementById('playground-preview');
const downloadBtn = document.getElementById('export-html');

function updatePreview() {
  if (!frame) return;
  const html = input.value;
  frame.srcdoc = `<!doctype html><html><head><link rel="stylesheet" href="/mycss-framework/assets/css/framework.css"></head><body style="padding:16px">${html}</body></html>`;
}

if (input) {
  input.addEventListener('input', updatePreview);
  updatePreview();
}

if (downloadBtn) {
  downloadBtn.addEventListener('click', () => {
    const blob = new Blob([input.value], { type: 'text/html' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'playground.html';
    document.body.appendChild(a);
    a.click();
    a.remove();
    URL.revokeObjectURL(url);
  });
}
