function saveProfile() {
    const data = {
        document_type:   document.getElementById('document_type').value,
        document_number: document.getElementById('document_number').value,
        phone:           document.getElementById('phone').value,
        company_rol:     document.getElementById('company_rol').value
    };

    if (!data.document_type || !data.document_number || !data.phone || !data.company_rol) {
        document.getElementById('profileMessage').innerHTML = '<div class="alert alert-danger">All fields are required</div>';
        return;
    }

    fetch('/web/api/complete_profile.php', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify(data)
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            profileModal.hide();
        } else {
            document.getElementById('profileMessage').innerHTML = '<div class="alert alert-danger">' + (data.error ?? 'Error saving profile') + '</div>';
        }
    })
    .catch(err => console.error('Error:', err));
}