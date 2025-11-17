<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Welcome to CodeIgniter 4!</title>
    <meta name="description" content="The small framework with powerful features">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">

    <!-- STYLES -->

    <style {csp-style-nonce}>
        * {
            transition: background-color 300ms ease, color 300ms ease;
        }

        .container {
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 120px;
        }

        table {
            border: 1px solid black;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }
    </style>
</head>

<body>

    <!-- HEADER: MENU + HEROE SECTION -->


    <!-- CONTENT -->

    <div class="container">
        <table>
            <thead>
                <tr>
                    <th>sno</th>

                    <th>Name</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>Education Qualification</th>
                    <th>Course</th>

                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php
                 foreach ($Staff_details as  $value) {
                    # code...
                ?>
                    <tr>
                        <td><?= $value['id']; ?></td>
                        <td><?= $value['name']; ?></td>
                        <td><?= $value['email']; ?></td>
                        <td><?= $value['gender'] == 0 ? 'Male' : 'Female'; ?></td>
                        <td><?= $value['q_edu']; ?></td>
                        <td><?= $value['q_course']; ?></td>
                        <td><a href="<?= base_url('home/edit/'. $value['id']) ?>" id="edit"  style="csolor: green;" href="">Edit</a> <button style="color: red;" type="submit" id="deletebtn">Delete</button></td>

                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- -->

</body>

</html>