<div class="container">
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <div class="card animated fadeIn w-100 p-3">
                <div class="card-body">
                    <h4>User Profile</h4>
                    <hr />
                    <div class="container-fluid m-0 p-0">
                        <div class="row m-0 p-0">
                            <div class="col-md-4 p-2">
                                <label>Email Address</label>
                                <input class="form-control" id="email" type="email" readonly placeholder="User Email" />
                            </div>
                            <div class="col-md-4 p-2">
                                <label>First Name</label>
                                <input class="form-control" id="firstName" type="text" placeholder="First Name" />
                            </div>
                            <div class="col-md-4 p-2">
                                <label>Last Name</label>
                                <input class="form-control" id="lastName" type="text" placeholder="Last Name" />
                            </div>
                            <div class="col-md-4 p-2">
                                <label>Mobile Number</label>
                                <input class="form-control" id="mobile" type="mobile" placeholder="Mobile" />
                            </div>
                        </div>
                        <div class="row m-0 p-0">
                            <div class="col-md-4 p-2">
                                <button class="btn w-100 bg-gradient-primary mt-3" onclick="onUpdate()">Update</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    getProfile();
    async function getProfile() {
        showLoader();
        let response = await axios.get("/api/user/profile");
        hideLoader();
        if (response.data['success'] === true) {
            response = response.data[0];
            document.getElementById('email').value = response['email'];
            document.getElementById('firstName').value = response['firstName'];
            document.getElementById('lastName').value = response['lastName'];
            document.getElementById('mobile').value = response['mobile'];
        } else {
            errorToast(response['message'])
        }

    }

    async function onUpdate() {


        let firstName = document.getElementById('firstName').value;
        let lastName = document.getElementById('lastName').value;
        let mobile = document.getElementById('mobile').value;

        if (firstName.length === 0) {
            errorToast('First Name is required')
        } else if (lastName.length === 0) {
            errorToast('Last Name is required')
        } else if (mobile.length === 0) {
            errorToast('Mobile is required')
        } else {
            showLoader();
            let response = await axios.put(`/api/user/profile`, {
                firstName: firstName,
                lastName: lastName,
                mobile: mobile
            })

            console.log(response);
            hideLoader();
            if (response.data['success'] === true) {
                successToast(response.data['message']);

                response = response.data[0];
                document.getElementById('email').value = response['email'];
                document.getElementById('firstName').value = response['firstName'];
                document.getElementById('lastName').value = response['lastName'];
                document.getElementById('mobile').value = response['mobile'];

            } else {
                errorToast(response.data['message'])
            }
        }
    }
</script>
