// Function to collect all sampling rows
function collectSamplingRows() {
  const rows = [];
  const samplingTable = document.querySelectorAll('#samplingTable tbody tr');
  samplingTable.forEach((row, rowIndex) => {
    const rowData = {
      rowIndex: rowIndex + 1,
      col1: row.querySelector('input[data-col="1"]').value,
      col2: row.querySelector('input[data-col="2"]').value,
      col3: row.querySelector('input[data-col="3"]').value,
      col4: row.querySelector('input[data-col="4"]').value,
      col5: row.querySelector('input[data-col="5"]').value,
    };
    rows.push(rowData);
  });
  return rows;
}

// Function to collect all form data
function collectFormData() {
  const data = {
    reportDate: document.getElementById('date').value,
    aqlLevel: document.getElementById('aqlLevel').value,
    model: document.getElementById('model').value,
    lotSize: document.getElementById('lotSize').textContent,
    pNumber: document.getElementById('pNumber').value,
    ctnQty: document.getElementById('ctnQty').value,
    totalCtn: document.getElementById('totalCtn').value,
    ncNumber: document.getElementById('ncNumber').value,
    fgt: document.getElementById('fgt').value,
    outLot: document.getElementById('outLot').value,
    drawingNo: document.getElementById('drawingNo').textContent,
    timestamp: document.getElementById('timeStamp').value,
    samplingRows: collectSamplingRows(),
  };
  return data;
}

// Function to send data to backend
function sendDataToBackend(data) {
  fetch('http://localhost/your_project_folder/save_checklist.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(data),
  })
  .then(response => response.json())
  .then(data => {
    console.log('Success:', data);
  })
  .catch((error) => {
    console.error('Error:', error);
  });
}




// Attach event listeners to all inputs
function attachEventListeners() {
  document.querySelectorAll('input, select').forEach(input => {
    input.addEventListener('input', () => {
      const data = collectFormData();
      sendDataToBackend(data);
    });
  });
}

// Call attachEventListeners after adding a new row
addRowBtn.addEventListener('click', (e) => {
  e.preventDefault();
  e.stopPropagation();
  const currentRows = samplingTableBody.querySelectorAll('tr').length;
  if (currentRows < MAX_ROWS) {
    samplingTableBody.appendChild(createRow(currentRows + 1));
    attachEventListeners(); // Reattach event listeners
    buildSequence();
  }
});

// Initial setup
attachEventListeners();
