<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Account Request</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f7fa;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 500px;
      margin: 40px auto;
      padding: 25px;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #333;
    }
    label {
      font-weight: bold;
      display: block;
      margin-top: 15px;
      color: #444;
    }
    input, textarea, button {
      width: 100%;
      padding: 10px;
      margin-top: 6px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 15px;
    }
    button {
      margin-top: 20px;
      background: #e63946;
      color: #fff;
      border: none;
      cursor: pointer;
      font-weight: bold;
    }
    button:hover {
      background: #d62828;
    }
    p.note {
      font-size: 13px;
      color: #666;
      margin-top: 15px;
    }
    .success-message {
      display: none;
      margin-top: 15px;
      padding: 10px;
      background: #4CAF50;
      color: white;
      border-radius: 6px;
      text-align: center;
    }
    .error-message {
      display: none;
      margin-top: 15px;
      padding: 10px;
      background: #e63946;
      color: white;
      border-radius: 6px;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Delete Account Request</h2>
    <form id="deleteAccountForm">
      @csrf
      <label for="phone">Registered Phone Number</label>
      <input type="text" id="phone" name="phone" required placeholder="Enter your registered phone number">

      <label for="reason">Reason for Deletion (optional)</label>
      <textarea id="reason" name="reason" rows="4" placeholder="Write your reason..."></textarea>

      <p class="note">⚠️ Once deleted, your account and data cannot be restored.</p>

      <button type="submit">Request Account Deletion</button>
    </form>

    <div class="success-message">✅ Your request has been submitted successfully!</div>
    <div class="error-message">❌ Something went wrong. Please try again.</div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $(document).ready(function() {
      $("#deleteAccountForm").on("submit", function(e) {
        e.preventDefault();
        $(".success-message, .error-message").hide(); // reset messages

        $.ajax({
          url: "{{ route('acc.del') }}",  // backend route
          type: "POST",
          data: $(this).serialize(),
          beforeSend: function() {
            $("button[type=submit]").prop("disabled", true).text("Processing...");
          },
          success: function(response) {
            setTimeout(function() {   // delay success message
              $(".success-message").fadeIn();
              $("#deleteAccountForm")[0].reset();
              $("button[type=submit]").prop("disabled", false).text("Request Account Deletion");
            }, 1000); // 1 second delay
          },
          error: function(xhr) {
            setTimeout(function() {
              $(".error-message").fadeIn();
              $("button[type=submit]").prop("disabled", false).text("Request Account Deletion");
            }, 1000);
          }
        });
      });
    });
  </script>
</body>
</html>
