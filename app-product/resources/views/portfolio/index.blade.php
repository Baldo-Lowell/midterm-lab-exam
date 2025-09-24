@extends('layouts.portfolio')

@section('title', $portfolio['name'] . ' - Portfolio')

@section('content')

<!-- Hero Section -->

<section class="hero-section">

    <div class="container">

        <img src="{{ $portfolio['profile_image'] }}" alt="{{ $portfolio['name'] }}" class="profile-img">

        <h1 class="display-4 mb-3">{{ $portfolio['name'] }}</h1>

        <h3 class="mb-4">{{ $portfolio['title'] }}</h3>

        <p class="lead mb-4">{{ $portfolio['bio'] }}</p>

    </div>

</section>

<!-- About Section -->

<section id="about" class="section">

    <div class="container">

        <h2 class="section-title">About Me</h2>

        <div style="display: flex; justify-content: space-around; text-align: center; margin-top: 40px;">
    <!-- Image 1 -->
    <div>
        <img src="{{ asset('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcST1y4oK6TYfRscINpW1nYBvNinKR0Qd7wDAg&s') }}" alt="Project 1" style="width: 300px; height: auto; border-radius: 8px;">
        <p style="margin-top: 10px;">Rich espresso blended with smooth chocolate perfect for your afternoon recharge</p>
    </div>

    <!-- Image 2 -->
    <div>
        <img src="{{ asset('https://cafetangocoffee.com/wp-content/uploads/2023/05/Flavors-Mocha.png') }}" alt="Project 2" style="width: 300px; height: auto; border-radius: 8px;">
        <p style="margin-top: 10px;">A creamy mix of dark chocolate and bold coffee flavors topped with whipped indulgence</p>
    </div>

    <!-- Image 3 -->
    <div>
        <img src="{{ asset('https://cafetangocoffee.com/wp-content/uploads/2024/09/Flavors-PumpkinSpice.png') }}" alt="Project 3" style="width: 300px; height: auto; border-radius: 8px;">
        <p style="margin-top: 10px;">"Cool, spiced, and everything nice your fall favorite in a cup"</p>
        
    </div>
</div>

        <!-- About content -->

    </div>

</section>

<!-- Projects Section -->

<section id="projects" class="section bg-light">

    <div class="container">

        <h2 class="section-title">Testimonials</h2>
<!-- Testimonial 1 -->
<div style="display: flex; align-items: center; margin: 40px auto; max-width: 1000px;">
    <!-- Left: Image -->
    <div style="flex: 1;">
        <img src="{{ asset('https://t3.ftcdn.net/jpg/06/49/71/98/360_F_649719870_0KjDq1hvvnto0WfYg08Lo1os3L1OLEUW.jpg') }}" alt="Customer 1" style="width: 100%; max-width: 300px; border-radius: 8px;">
    </div>

    <!-- Right: Text -->
    <div style="flex: 2; padding-left: 30px;">
        <h3>“A Cozy Coffee Escape”</h3>
        <p style="font-size: 16px; line-height: 1.6;">
            “I stumbled across this place one rainy morning, and it instantly became my go-to. Their caramel latte is unmatched, and the quiet vibes are perfect for reading or working.”
        </p>
        <p style="font-style: italic;">– Mark L., freelance designer</p>
    </div>
</div>

<!-- Testimonial 2 -->
<div style="display: flex; align-items: center; margin: 40px auto; max-width: 1000px;">
    <!-- Left: Image -->
    <div style="flex: 1;">
        <img src="{{ asset('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTN3-b6hE_5K-l4bv_gBuFtF5zWoPEhSkLsuw&s') }}" alt="Customer 2" style="width: 100%; max-width: 300px; border-radius: 8px;">
    </div>

    <!-- Right: Text -->
    <div style="flex: 2; padding-left: 30px;">
        <h3>“Feels Like Home”</h3>
        <p style="font-size: 16px; line-height: 1.6;">
            “Every visit feels like coming home. The staff are friendly, the atmosphere is warm, and the cappuccino always hits just right.”
        </p>
        <p style="font-style: italic;">– Ayesha M., small business owner</p>
    </div>
</div>

<!-- Testimonial 3 -->
<div style="display: flex; align-items: center; margin: 40px auto; max-width: 1000px;">
    <!-- Left: Image -->
    <div style="flex: 1;">
        <img src="{{ asset('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRC8kiSH5ZSAcVoj3tAQQDoP_ux0sSricMyUg&s') }}" alt="Customer 3" style="width: 100%; max-width: 300px; border-radius: 8px;">
    </div>

    <!-- Right: Text -->
    <div style="flex: 2; padding-left: 30px;">
        <h3>“Best Coffee in Town”</h3>
        <p style="font-size: 16px; line-height: 1.6;">
            “I’ve tried every café in the city, and this one tops them all. Quality beans, skilled baristas, and a killer cold brew.”
        </p>
        <p style="font-style: italic;">– Diego S., software engineer</p>
    </div>
</div>

        <!-- Projects content -->

    </div>

</section>

<!-- Contact Section -->

<section id="contact" class="section">

    <div class="container">

        <h2 class="section-title">Contact</h2>

        <?php
$name = $email = $message = "";
$nameErr = $emailErr = $messageErr = $successMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["name"]))) $nameErr = "Name is required";
    else $name = htmlspecialchars(trim($_POST["name"]));

    if (empty(trim($_POST["email"]))) $emailErr = "Email is required";
    elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) $emailErr = "Invalid email format";
    else $email = htmlspecialchars(trim($_POST["email"]));

    if (empty(trim($_POST["message"]))) $messageErr = "Message is required";
    else $message = htmlspecialchars(trim($_POST["message"]));

    if (!$nameErr && !$emailErr && !$messageErr) {
        $to = "your-email@example.com"; // your email here
        $subject = "Contact Form Message from $name";
        $body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
        $headers = "From: $email";

        if (mail($to, $subject, $body, $headers)) {
            $successMsg = "Thank you for contacting us!";
            $name = $email = $message = "";
        } else {
            $successMsg = "Sorry, something went wrong.";
        }
    }
}
?>

<?php if ($successMsg): ?>
    <p style="color: green;"><?php echo $successMsg; ?></p>
<?php endif; ?>

<form method="post" action="" style="max-width: 400px;">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo $name; ?>">
    <br><small style="color:red;"><?php echo $nameErr; ?></small><br>

    <label>Mobile Number:</label><br>
    <input type="email" name="email" value="<?php echo $email; ?>">
    <br><small style="color:red;"><?php echo $emailErr; ?></small><br>

    <label>Message:</label><br>
    <textarea name="message" rows="4"><?php echo $message; ?></textarea>
    <br><small style="color:red;"><?php echo $messageErr; ?></small><br>

    <button type="submit">Submit</button>
</form>

        
        <!-- Contact content -->

    </div>

</section>

@endsection