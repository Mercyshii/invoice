<!DOCTYPE html>
<html>
<head>
    <style>
        .form-container {
            width: 50%;
            margin: 20px auto;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .submit-btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .submit-btn:hover {
            background-color: #45a049;
        }
        .cancel-btn {
            background-color:rgb(50, 52, 153);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Add New Client</h2>
        <?php if(isset($error)): ?>
            <div style="color: red; margin-bottom: 15px;"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if(isset($success)): ?>
            <div style="color: green; margin-bottom: 15px;"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form action="<?php echo site_url('py/James_tests/save_client'); ?>" method="POST">
            <div class="form-group">
                <label for="company_name">Company's Name:</label>
                <input type="text" id="company_name" name="company_name" required>
            </div>
            
            <div class="form-group">
                <label for="contact_person_name">Client's Name:</label>
                <input type="text" id="contact_person_name" name="contact_person_name" required>
            </div>
            
            <div class="form-group">
                <label for="contact_person_phone">Contact's Phone:</label>
                <input type="tel" id="contact_person_phone" name="contact_person_phone" required>
            </div>
            
            <div class="form-group">
                <label for="contact_person_email">Contact's Email:</label>
                <input type="email" id="contact_person_email" name="contact_person_email" required>
            </div>
            
            <button type="submit" class="submit-btn">Add Client</button>
            <button type="button" class="cancel-btn"><a href="<?= site_url('py/James_tests/clients_list') ?>" style="color: white; text-decoration: none;">Cancel</a></button>
        </form>
    </div>
</body>
</html> 