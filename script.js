function showBeds() {
    fetch('get_beds.php')
        .then(response => response.json())
        .then(data => {
            const table = document.getElementById('bedsTable');
            const tbody = table.querySelector('tbody');
            tbody.innerHTML = '';

            data.forEach(hospital => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${hospital.hospital_name}</td>
                    <td>${hospital.icu_beds}</td>
                    <td>${hospital.general_beds}</td>
                    <td>${hospital.emergency_beds}</td>
                `;
                tbody.appendChild(row);
            });

            table.style.display = 'table';
        })
        .catch(error => {
            alert('Error fetching bed data: ' + error);
        });
}

document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('checkBedsBtn');
    if(btn){
        btn.addEventListener('click', showBeds);
    }
});