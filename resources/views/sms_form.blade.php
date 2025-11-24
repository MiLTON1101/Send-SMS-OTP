<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>How to send SMS to a real Phone number!</title>
</head>
<body>
    <div class="container mt-3">
        <div class="row">
            <div class="col-lg-3"></div>
            <div class="col-lg-6">
                <br>
                <h2>How to send SMS/OTP to a real phone number!</h2>
                <form class="mt-5" action="{{ route('sms.send') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="phone" class="form-label">Enter Phone Number</label>
                        <input type="text" class="form-control" name="phone" id="phone" placeholder="+880" required>                        
                    </div>
                    {{-- <div class="mb-3">
                        <label for="message" class="form-label">Enter Message</label>
                        <textarea class="form-control" name="message" id="message" rows="4" placeholder="Type your message here..." required></textarea>
                    </div> --}}
                    {{-- <button type="submit" class="btn btn-primary">Send SMS</button> --}}
                    <button type="submit" class="btn btn-primary">Send OTP</button>
                </form>
            </div>
            <div class="col-lg-3"></div>
        </div>
    </div>
</body>
</html>