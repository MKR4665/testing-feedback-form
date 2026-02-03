<?php
include_once("./header.php");
?>

<div style="margin-top: 100px;">
  <div class=" hero-section w-75 mx-auto py-2">
    <h2 class="text-center mt-3">Testing Report Form</h2>
    <div class="hero-section1 w-100 bg-white text-dark px-5 py-4 rounded mt-3">
      <h3 style="color: #141c5e;" class="text-center py-2">NATURE FRESH DRINKING WATRE</h3>
      <form class="row g-3" id="projectForm" action="send_mail.php" method="POST" onsubmit="return validateForm()"
        enctype="multipart/form-data">
        <div class="col-md-4">
          <label for="testing_id" class="form-label">TESTING Email</label>
          <input type="email" class="form-control" id="testing_id" name="testing_id" placeholder="Enter Testing Email"
            required>
        </div>
        <div class="col-md-4">
          <label for="tester_name" class="form-label">TESTER NAME</label>
          <input type="text" class="form-control" id="tester_name" name="tester_name" placeholder="Enter Tester Name"
            required>
        </div>
        <div class="col-md-4">
          <label for="date" class="form-label">Day & Time</label>
          <input type="date" class="form-control" id="date" name="day_date" aria-describedby="inputGroupPrepend2"
            required>
        </div>
        <div class="col-md-6">
          <label for="device_name" class="form-label">DEVICE NAME</label>
          <input type="text" class="form-control" id="device_name" name="device_name" required>
        </div>
        <div class="col-md-6">
          <label for="login_time" class="form-label">LOGIN TIME</label>
          <input type="datetime-local" class="form-control" id="login_time" name="login_time" required>
        </div>
        <div class="col-md-6">
          <label for="logout_time" class="form-label">LOGOUT TIME</label>
          <input type="datetime-local" class="form-control" id="logout_time" name="logout_time" required>
        </div>

        <div class="col-md-6">
          <label for="feedback" class="form-label">Feedback/Remark</label>
          <input type="text" class="form-control" id="feedback" name="feedback" placeholder="Enter Feedback/Remark">
        </div>
        <div>
          <p class="font-weight: 700">ANY PROBLEM WHILE USING.</p>
          <div class="form-check form-check-inline d-flex gap-5 col-md-4">
            <div>
              <input class="form-check-input" type="radio" name="problem" id="problem_yes" value="Yes" required>
              <label class="form-check-label" for="problem_yes">Yes</label>
            </div>
            <div>
              <input class="form-check-input" type="radio" name="problem" id="problem_no" value="No" checked required>
              <label class="form-check-label" for="problem_no">No</label>
            </div>
          </div>
          <div class="col-md-6 d-none" id="fileBox">
            <label for="formFileLg" class="form-label">Large file input example</label>
            <input class="form-control form-control-lg" id="formFileLg" name="formFiledLg" type="file">
          </div>

          <div class=" w-100 d-flex justify-content-end">
            <button style="background-color: #141c5e; color: white;" class="btn btn-dark duration-300 btn-login1"
              type="submit" id="submitBtn">
              <span id="btn-text">Submit form</span>
              <span id="btnLoader" class="spinner-border spinner-border-sm d-none"></span>
              <span class="btn-loader hidden"></span>
            </button>
          </div>
      </form>
    </div>
  </div>
</div>


<div class="modal fade" id="successModal" tabindex="-1">

  <div class="modal-dialog modal-dialog-centered">

    <div class="modal-content shadow">

      <div style="background-color: #141c5e; color: white;" class="modal-header">
        <h5 class="modal-title">Success</h5>
        <button type="button" style="background-color: white; color: #e91c0e;" class="btn-close"
          onclick="closePopup()"></button>
      </div>

      <div class="modal-body text-center">

        <div class="mb-3 fs-1 text-success">✔</div>

        <h5 id="popupMsg">Submitted Successfully</h5>

      </div>

      <div class="modal-footer justify-content-center">

        <button style="background-color: #141c5e; color: white;" class="btn btn-success" onclick="closePopup()">
          OK
        </button>

      </div>

    </div>

  </div>

</div>

<script>
  document.addEventListener("DOMContentLoaded", function () {

    let yesRadio = document.getElementById("problem_yes");
    let noRadio = document.getElementById("problem_no");
    let fileBox = document.getElementById("fileBox");

    function toggleFileBox() {

      if (yesRadio.checked) {
        fileBox.classList.remove("d-none"); 
      } else {
        fileBox.classList.add("d-none"); 
      }

    }


    toggleFileBox();


    yesRadio.addEventListener("change", toggleFileBox);
    noRadio.addEventListener("change", toggleFileBox);

  });

  let fileInput = document.getElementById("formFileLg");

  function toggleFileBox() {
    if (yesRadio.checked) {
      fileBox.classList.remove("d-none");
      fileInput.required = true;
    } else {
      fileBox.classList.add("d-none");
      fileInput.required = false;
      fileInput.value = "";
    }
  }

</script>



<script>


  document.addEventListener("DOMContentLoaded", function () {

    let form = document.getElementById("projectForm");
    let btn = document.getElementById("submitBtn");
    let loader = document.getElementById("btnLoader");

    let successModal = new bootstrap.Modal(
      document.getElementById('successModal')
    );


    form.addEventListener("submit", function (e) {

      e.preventDefault();

      btn.classList.add("loading");
      loader.classList.remove("d-none");

      let formData = new FormData(form);

      fetch("send_mail.php", {
        method: "POST",
        body: formData
      })

        .then(res => {
          if (!res.ok) {
            throw new Error("HTTP Error: " + res.status);
          }
          return res.json();
        })

        .then(data => {

          btn.classList.remove("loading");
          loader.classList.add("d-none");


          document.getElementById("popupMsg").innerText = data.msg;

      
          successModal.show();

    
          if (data.status === 200) {
            form.reset();
          }

        })

        .catch(err => {

          btn.classList.remove("loading");
          loader.classList.add("d-none");

          document.getElementById("popupMsg").innerText = "Server Error!";
          successModal.show();

        });

    });


 
    window.closePopup = function () {
      successModal.hide();
    }

  });

</script>












<script>
  function validateForm() {

    let testing_id = document.getElementById("testing_id").value;
    let tester_name = document.getElementById("tester_name").value;
    let device_name = document.getElementById("device_name").value;

    if (testing_id === "" || tester_name === "" || device_name === "") {
      alert("All fields are required!");
      return false;
    }

    return true;

  }

</script>


<?php
include_once("./footer.php");
?>