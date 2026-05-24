<!DOCTYPE html>
<html>
<head>

    <title>AJAX CRUD</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">

                <h3>AJAX CRUD</h3>

                <button class="btn btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#userModal"
                        onclick="addUser()">
                    Add User
                </button>

            </div>

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                <?php foreach($users as $user): ?>

                    <tr>

                        <td><?= $user->id ?></td>

                        <td>
                            <?= $user->first_name ?>
                            <?= $user->last_name ?>
                        </td>

                        <td><?= $user->email ?></td>

                        <td><?= $user->phone ?></td>

                        <td>

                            <?php if($user->image): ?>

                                <img src="<?= base_url('uploads/users/'.$user->image) ?>"
                                     width="60">

                            <?php endif; ?>

                        </td>

                        <td>

                            <button class="btn btn-warning btn-sm"
                                    onclick="editUser(<?= $user->id ?>)">
                                Edit
                            </button>

                            <button class="btn btn-danger btn-sm"
                                    onclick="deleteUser(<?= $user->id ?>)">
                                Delete
                            </button>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<div class="modal fade" id="userModal">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form id="userForm" enctype="multipart/form-data">

                <div class="modal-header">

                    <h5 class="modal-title">User Form</h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <input type="hidden" name="id" id="id">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label>First Name</label>

                            <input type="text"
                                   name="first_name"
                                   id="first_name"
                                   class="form-control">

                            <div id="first_name_error"></div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Last Name</label>

                            <input type="text"
                                   name="last_name"
                                   id="last_name"
                                   class="form-control">

                            <div id="last_name_error"></div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Email</label>

                            <input type="email"
                                   name="email"
                                   id="email"
                                   class="form-control">

                            <div id="email_error"></div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Phone</label>

                            <input type="text"
                                   name="phone"
                                   id="phone"
                                   class="form-control">

                            <div id="phone_error"></div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Gender</label>

                            <select name="gender"
                                    id="gender"
                                    class="form-select">

                                <option value="">Select</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>

                            </select>

                            <div id="gender_error"></div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Status</label>

                            <select name="status"
                                    id="status"
                                    class="form-select">

                                <option value="">Select</option>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>

                            </select>

                            <div id="status_error"></div>

                        </div>

                        <div class="col-md-12 mb-3">

                            <label>Image</label>

                            <input type="file"
                                   name="image"
                                   class="form-control">

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="submit"
                            class="btn btn-primary">
                        Save
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

let saveMethod = 'add';

function addUser()
{
    saveMethod = 'add';

    $('#userForm')[0].reset();
}

$('#userForm').submit(function(e){

    e.preventDefault();

    let url = saveMethod == 'add'
        ? '<?= base_url('users/store') ?>'
        : '<?= base_url('users/update') ?>';

    let formData = new FormData(this);

    $.ajax({

        url: url,

        type: 'POST',

        data: formData,

        contentType: false,

        processData: false,

        dataType: 'json',

        success: function(response)
        {
            $('.text-danger').html('');

            if(response.status == false)
            {
                $('#first_name_error').html(response.errors.first_name);
                $('#last_name_error').html(response.errors.last_name);
                $('#email_error').html(response.errors.email);
                $('#phone_error').html(response.errors.phone);
                $('#gender_error').html(response.errors.gender);
                $('#status_error').html(response.errors.status_field);
            }
            else
            {
                alert(response.message);

                location.reload();
            }
        }
    });
});

function editUser(id)
{
    saveMethod = 'edit';

    $('#userForm')[0].reset();

    $.ajax({

        url: '<?= base_url('users/edit/') ?>'+id,

        type: 'GET',

        dataType: 'json',

        success: function(data)
        {
            $('#id').val(data.id);
            $('#first_name').val(data.first_name);
            $('#last_name').val(data.last_name);
            $('#email').val(data.email);
            $('#phone').val(data.phone);
            $('#gender').val(data.gender);
            $('#status').val(data.status);

            $('#userModal').modal('show');
        }
    });
}

function deleteUser(id)
{
    if(confirm('Are you sure want to delete?'))
    {
        $.ajax({

            url: '<?= base_url('users/delete') ?>',

            type: 'POST',

            data: {
                id:id
            },

            dataType: 'json',

            success: function(response)
            {
                location.reload();
            }
        });
    }
}

</script>

</body>
</html>
