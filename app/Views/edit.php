<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .edit-form-container {
            width: 450px;
            margin: 30px auto;
            padding: 25px;
            border-radius: 12px;
            background: #ffffff;

            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.1);
        }

        .edit-form-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .edit-form-group {
            margin-bottom: 18px;
        }

        .edit-form-group label {
            margin-bottom: 8px;
            font-weight: bold;
        }

        .edit-form-group input {
            width: 100%;
            padding: 8px;
            border-radius: 8px;
            font-size: 14px;
            border: 1px solid #ccc;

            transition: 0.54s;
        }

        .edit-form-group input:focus {
            border-color: #007bff;
            outline: none;
        }

        .edit-btn {
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: white;
            font-weight: bold;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.99s;
        }

        .edit-btn:hover {
            background: red;

        }

        .gender-group {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-top: 10px;

        }

        .gender-option {
            display: flex;
            align-items: center;
            gap: 6px;
        }
    </style>
</head>

<body>
    <div class="edit-form-container">
        <h2>Edit Staff</h2>

        <form method="post" action="<?= base_url('home/update/' . $Staff_details['id']) ?>">

            <div class="edit-form-group" style="display: none;">
                <label>ID</label>
                <input type="text" value="<?= $Staff_details['id'] ?>" readonly>
            </div>

            <div class="edit-form-group">
                <label>Name</label>
                <input type="text" name="name" value="<?= $Staff_details['name'] ?>">
            </div>

            <div class="edit-form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= $Staff_details['email'] ?>">
            </div>

            <div class="edit-form-group">
                <label>Gender</label>
                <div class="gender-group">

                    <label class="gender-option">
                        <input type="radio" name="gender" value="0"
                            <?= ($Staff_details['gender'] == 0) ? 'checked' : '' ?>>
                        Male
                    </label>
                    <label class="gender-option">

                        <input type="radio" name="gender" value="1"
                            <?= ($Staff_details['gender'] == 1) ? 'checked' : '' ?>>
                        Female
                    </label>
                </div>
            </div>


            <div class="edit-form-group">
                <label>Qualification</label>
                <input type="text" name="q_edu" value="<?= $Staff_details['q_edu'] ?>">
            </div>

            <div class="edit-form-group">
                <label>Course</label>
                <input type="text" name="q_course" value="<?= $Staff_details['q_course'] ?>">
            </div>

            <button type="submit" class="edit-btn">Update</button>
        </form>
    </div>
</body>

</html>