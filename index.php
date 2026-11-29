<?php
$page_title = "Voltora - Smart Energy Management";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $page_title; ?></title>

    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

    <header>

        <div class="logo">
            ⚡ VOLTORA
        </div>

        <nav>
            <a href="index.php">Home</a>
            <a href="#features">Features</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
        </nav>

        <div class="header-buttons">
            <a href="#login">Login</a>
            <a href="#dashboard">Get Started</a>
        </div>

    </header>


    <section class="hero">

        <div class="hero-content">

            <p>SMART ENERGY MANAGEMENT SYSTEM</p>

            <h1>
                Power Your Future
                <span>With Smart Energy</span>
            </h1>

            <p>
                Manage electricity usage, calculate bills
                and monitor your energy consumption
                with one smart platform.
            </p>

            <a href="#dashboard">Explore Dashboard</a>

            <a href="#features">Learn More</a>

        </div>


        <div class="hero-card">

            <h3>Electricity Overview</h3>

            <h1>245 Units</h1>

            <p>Monthly Energy Consumption</p>

            <hr>

            <h2>৳ 1,960</h2>

            <p>Estimated Electricity Bill</p>

        </div>

    </section>


    <section id="features">

        <h2>Our Smart Features</h2>

        <p>
            Everything you need to manage electricity
            in one place.
        </p>


        <div class="features-container">

            <div class="feature-card">
                <h3>⚡ Bill Calculator</h3>
                <p>
                    Calculate electricity bills
                    automatically.
                </p>
            </div>


            <div class="feature-card">
                <h3>👥 Customer Management</h3>
                <p>
                    Add, update, search and manage
                    customer information.
                </p>
            </div>


            <div class="feature-card">
                <h3>📊 Usage Analytics</h3>
                <p>
                    Monitor monthly electricity
                    consumption.
                </p>
            </div>


            <div class="feature-card">
                <h3>✉ Email Notification</h3>
                <p>
                    Send electricity bill notifications
                    through email.
                </p>
            </div>


            <div class="feature-card">
                <h3>📋 Bill History</h3>
                <p>
                    View previous electricity bills
                    and payment records.
                </p>
            </div>


            <div class="feature-card">
                <h3>📄 Bill Download</h3>
                <p>
                    Print and download electricity
                    bill reports.
                </p>
            </div>

        </div>

    </section>

    <section id="about">

        <h2>About Voltora</h2>

        <p>
            Voltora is a smart electricity billing
            and energy management system.

            It helps users calculate electricity bills,
            manage customers and monitor energy usage
            easily.
        </p>

    </section>


   <section id="dashboard">
    <h2>Voltora Dashboard</h2>
    <p>Manage all your electricity services from one place.</p>

    <div class="features-container">

        <div class="feature-card">
            <h3>Customer Registration</h3>
            <p>Add a new customer.</p>
            <a href="backend/customer.php">Open</a>
        </div>

        <div class="feature-card">
            <h3>Customer List</h3>
            <p>View all customers.</p>
            <a href="backend/customer_list.php">Open</a>
        </div>

        <div class="feature-card">
            <h3>Bill Calculator</h3>
            <p>Calculate electricity bills.</p>
            <a href="backend/bill.php">Open</a>
        </div>

        <div class="feature-card">
            <h3>Bill History</h3>
            <p>View previous bills.</p>
            <a href="backend/history.php">Open</a>
        </div>

        <div class="feature-card">
            <h3>Payment Management</h3>
            <p>Save customer payments.</p>
            <a href="backend/payment.php">Open</a>
        </div>

        <div class="feature-card">
            <h3>Payment History</h3>
            <p>View payment records.</p>
            <a href="backend/payment_history.php">Open</a>
        </div>
        <div class="feature-card">
            <h3>Usage Analytics</h3>
            <p>View total customers, bills, units and revenue.</p>
            <a href="backend/analytics.php">Open</a>
       </div>

    </div>
</section>

    <section id="contact">

        <h2>Contact Us</h2>

        <p>Email: support@voltora.com</p>

        <p>Smart Energy. Smarter Future.</p>

    </section>


    <footer>

        <h2>⚡ VOLTORA</h2>

        <p>Smart Energy. Smarter Future.</p>

        <p>
            © 2026 Voltora. All Rights Reserved.
        </p>

    </footer>


    <script src="assets/script.js"></script>

</body>
</html>