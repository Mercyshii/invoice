<div class="modal-content">
    <span class="close-modal" onclick="closeModal()">&times;</span>
    <h2>Edit Client</h2>
    <form id="editClientForm" onsubmit="submitEditClient(event)">
        <input type="hidden" id="client_id" name="client_id" value="<?= isset($client_id) ? $client_id : '' ?>">
        
        <div class="form-group">
            <label for="company_name">Company Name</label>
            <input type="text" id="company_name" name="company_name" value="<?= isset($company_name) ? $company_name : '' ?>" required>
        </div>

        <div class="form-group">
            <label for="contact_person_name">Contact's Name</label>
            <input type="text" id="contact_person_name" name="contact_person_name" value="<?= isset($contact_person_name) ? $contact_person_name : '' ?>" required>
        </div>

        <div class="form-group">
            <label for="contact_person_phone">Contact's Phone</label>
            <input type="tel" id="contact_person_phone" name="contact_person_phone" value="<?= isset($contact_person_phone) ? $contact_person_phone : '' ?>" required>
        </div>

        <div class="form-group">
            <label for="contact_person_email">Contact's  Email</label>
            <input type="email" id="contact_person_email" name="contact_person_email" value="<?= isset($contact_person_email) ? $contact_person_email : '' ?>" required>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary">Update Client</button>
            <button type="button" class="btn btn-danger" onclick="closeModal()">Cancel</button>
        </div>
    </form>
</div> 