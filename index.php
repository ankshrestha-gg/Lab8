<?php require_once './includes/header.php' ?>

<form action="receive.php" method="POST" class="row g-3">
  <div class="col-md-6">
    <label for="inputEmail4" class="form-label">Email</label>
    <input type="email" class="form-control" id="inputEmail4" name="email" required>
  </div>

  <div class="col-12">
    <label for="inputAddress" class="form-label">Address</label>
    <input type="text" class="form-control" id="inputAddress" name="address" placeholder="1234 Main St" required>
  </div>

  <div class="col-md-6">
    <label for="inputCity" class="form-label">City</label>
    <input type="text" class="form-control" id="inputCity" name="city" required>
  </div>

  <div class="col-md-4">
    <label for="inputState" class="form-label">Province</label>
    <select id="inputState" name="province" class="form-select" required>
      <option value="" selected disabled>Choose...</option>
      <option>Alberta</option>
      <option>British Columbia</option>
      <option>Manitoba</option>
      <option>New Brunswick</option>
      <option>Newfoundland and Labrador</option>
      <option>Northwest Territories</option>
      <option>Nova Scotia</option>
      <option>Nunavut</option>
      <option>Ontario</option>
      <option>Prince Edward Island</option>
      <option>Quebec</option>
      <option>Saskatchewan</option>
      <option>Yukon</option>
    </select>
  </div>

  <div class="col-md-2">
    <label for="inputZip" class="form-label">Postal Code</label>
    <input type="text" class="form-control" id="inputZip" name="postal_code" required>
  </div>
  
  <div class="col-12">
    <button type="submit" class="btn btn-primary" name="submit">Submit</button>
  </div>
</form>


<div class="container">
  <div class="row justify-content-center mt-5">
    <div class="col-16 col-md-14">
      <a href="viewrecords.php" class="btn btn-info w-100 view-btn"> View Record</a>
    </div>
  </div>
</div>

<!-- Delete by Primary Key (matches your screenshot) -->
<form action="delete.php" method="POST" class="container mt-3">
  <div class="row g-2">
    <!-- Green "button" that contains the input -->
    <div class="col-3">
      <div class="btn btn-success w-100 d-flex align-items-center justify-content-between px-3 pk-wrap">
        <span>Primary Key</span>
        <input type="number" name="client_id" class="pk-input" min="1" required />
      </div>
    </div>

    <!-- Long red delete button with exact text -->
    <div class="col-9">
      <button type="submit" class="btn btn-danger w-100">
        To delete a record, click this button
      </button>
    </div>
  </div>
</form>




<?php require_once './includes/footer.php' ?>