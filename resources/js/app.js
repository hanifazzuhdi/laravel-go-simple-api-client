require('./bootstrap');

// get config values from meta tags
const currentPage = document.head.querySelector('meta[name="current-page"]').content;

if (currentPage === 'customers.edit') {
    const deleteFamily = (id, cb = null) => {
        id = parseInt(id)

        if (id <= 0) return

        if (confirm('Are you sure you want to delete this family member?')) {
            axios.post(`/customers/families/${id}/delete`)
                .then(res => {
                    if (res.status === 200) {
                        alert('Family member deleted successfully.');
                        if (cb) {
                            cb();
                        }
                    } else {
                        alert('Failed to delete family member.');
                    }
                })
                .catch(err => {
                    console.error('Error deleting family member:', err);
                });
        }
    }

    const buttonAddFamily = document.getElementById('buttonAddFamily');

    const date = new Date();
    const maxDate = date.toISOString().split('T')[0];

    buttonAddFamily.addEventListener('click', function () {
        const familyContainer = document.getElementById('familyListContainer');
        const newFamilyMemberDiv = document.createElement('div')

        newFamilyMemberDiv.innerHTML = `<div class="row mb-3">
            <div class="col-md-5">
                <label class="form-label" for="fl_name_1">Name</label>
                <input class="form-control" name="fl_name[]" placeholder="Input family name" id="fl_name_1" value="" required>
            </div>
            <div class="col-md-5">
                <label class="form-label" for="fl_dob_1">Date of Birth</label>
                <input class="form-control" type="date" name="fl_dob[]" id="fl_dob_1" placeholder="Choose date" value="" required max="${maxDate}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-danger btn-destroy-family" type="button" data-id="0">Delete</button>
            </div>
            <input type="hidden" name="fl_id[]" value="0">
            <input type="hidden" name="fl_relation[]" value="Family">
        </div>`;

        familyContainer.appendChild(newFamilyMemberDiv);

        newFamilyMemberDiv.querySelector('.btn-destroy-family').addEventListener('click', function () {
            deleteFamily(0);
            newFamilyMemberDiv.remove();
        });
    });

    const buttonDeleteFamilies = document.querySelectorAll('.btn-destroy-family');

    buttonDeleteFamilies.forEach(button => {
        button.addEventListener('click', function () {
            const familyId = this.getAttribute('data-id');
            deleteFamily(familyId, () => {
                this.closest('.row').remove()
            });
        });
    });
}