<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

<script>
document.getElementById('viewReportBtn').addEventListener('click', function () {
  if (!appointmentData.length) {
    alert("No data available to generate the report.");
    return;
  }

  const { jsPDF } = window.jspdf;
  const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });

  const clinicName = "Green Paw Veterinary Clinic";
  const clinicAddress = "123 Petcare Avenue, Barangay Malinis, Batangas City";
  const reportTitle = "Appointment Report";
  const generationDate = new Date().toLocaleDateString();

  const addHeaderFooter = (data) => {
    doc.setFontSize(14);
    doc.setTextColor(33, 37, 41);
    doc.text(clinicName, 14, 15);
    doc.setFontSize(10);
    doc.setTextColor(100);
    doc.text(clinicAddress, 14, 21);
    doc.setFontSize(12);
    doc.setTextColor(40);
    doc.text(reportTitle, 14, 30);

    doc.setFontSize(9);
    doc.setTextColor(90);
    doc.text("Filtered: " + document.getElementById('filterSelect').value.toUpperCase(), 14, 36);

    let completed = 0, pending = 0, cancelled = 0;
    appointmentData.forEach(row => {
      if (row.status === 'Completed') completed++;
      else if (row.status === 'Pending') pending++;
      else cancelled++;
    });

    doc.text(`Total Appointments: ${appointmentData.length}`, 14, 42);
    doc.text(`✔ Completed: ${completed}   ⏳ Pending: ${pending}   ✖ Cancelled/No-shows: ${cancelled}`, 14, 48);

    const pageHeight = doc.internal.pageSize.height;
    doc.setFontSize(9);
    doc.setTextColor(120);
    doc.text(`Generated on: ${generationDate}`, 14, pageHeight - 10);
    doc.text(`Page ${data.pageNumber}`, doc.internal.pageSize.width - 30, pageHeight - 10);
  };

  const tableData = appointmentData.map(row => [
    row.RFID_UID,
    row.petname,
    row.owner_name,
    row.date,
    row.time,
    row.status
  ]);

  doc.autoTable({
    startY: 52,
    head: [['UID', 'Pet Name', 'Owner', 'Date', 'Time', 'Status']],
    body: tableData,
    styles: { fontSize: 8, cellPadding: 2 },
    headStyles: {
      fillColor: [63, 135, 255],
      textColor: 255,
      fontStyle: 'bold'
    },
    alternateRowStyles: { fillColor: [245, 245, 245] },
    didDrawPage: addHeaderFooter,
    margin: { top: 52 }
  });

  const blob = doc.output('blob');
  const url = URL.createObjectURL(blob);
  document.getElementById('pdfFrame').src = url;
  const modal = new bootstrap.Modal(document.getElementById('pdfModal'));
  modal.show();
});
</script>
