<div class="modal-content">
    <span class="close-modal" onclick="closeModal()">&times;</span>
    <h2>Add New Client</h2>
    <form id="addClientForm" onsubmit="submitAddClient(event)">
        <div class="form-group">
            <label for="add_company_name">Company Name</label>
            <input type="text" id="add_company_name" name="company_name" required>
        </div>

        <div class="form-group">
            <label for="add_contact_person_name">Contact's Name</label>
            <input type="text" id="add_contact_person_name" name="contact_person_name" required>
        </div>

        <div class="form-group">
            <label for="add_contact_person_phone">Contact's Phone</label>
            <input type="tel" id="add_contact_person_phone" name="contact_person_phone" required>
        </div>

        <div class="form-group">
            <label for="add_contact_person_email">Contact's Email</label>
            <input type="email" id="add_contact_person_email" name="contact_person_email" required>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary">Add Client</button>
            <button type="button" class="btn btn-danger" onclick="closeModal()">Cancel</button>
        </div>
    </form>
</div> 