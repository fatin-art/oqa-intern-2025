document.querySelectorAll('.inspector-input').forEach(input => {
  input.addEventListener('input', function(e) {
    const scannedId = e.target.value.trim();
    const previewId = `qr-preview-${input.dataset.col}`;
    const previewDiv = document.getElementById(previewId);

    // Clear previous preview
    previewDiv.innerHTML = '';

    // Find the worker with the matching ID
    const workers = JSON.parse(localStorage.getItem('workers')) || [];
    const worker = workers.find(w => w.batch === scannedId);

    if (worker) {
      // Generate and display the QR code
      const canvas = document.createElement('canvas');
      new QRious({
        element: canvas,
        value: `----------- Worker Info -----------
Name: ${worker.name}
Batch: ${worker.batch}
Department: ${worker.dept}
Join Date: ${formatDate(worker.joinDate)}
-----------------------------------`,
        size: 20
      });
      previewDiv.appendChild(canvas);
    }
  });
});
