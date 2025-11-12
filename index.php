<!DOCTYPE html>
<html>
<head>
    <title>My Portfolio</title>
    <style>
        /* Basic page styling */
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #74ABE2, #5563DE);
            color: #333;
            text-align: center;
            padding: 50px;
            margin: 0;
        }

        /* Header */
        h1 {
            color: white;
            font-size: 2.5em;
            margin-bottom: 20px;
        }

        /* Profile Image */
        img {
            border-radius: 50%;
            border: 4px solid white;
            width: 150px;
            height: 150px;
            object-fit: cover;
            margin-bottom: 20px;
        }

        /* Paragraphs */
        p {
            color: white;
            font-size: 1.2em;
            margin: 10px 0;
        }

        /* Contact link */
        a {
            display: inline-block;
            margin-top: 30px;
            text-decoration: none;
            background-color: white;
            color: #5563DE;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: bold;
            transition: background-color 0.3s, color 0.3s;
        }

        a:hover {
            background-color: #5563DE;
            color: white;
        }

        /* Optional: Card-style container */
        .container {
            background-color: rgba(255, 255, 255, 0.1);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to My Portfolio</h1>
        <img src="your-photo.jpg" alt="My Photo">
        <p>Hello! I am <b>Noel M. Omnes Jr.</b></p>
        <p>BSIT 2-Y1-6</p>
        <p>This is my simple portfolio website.</p>
        <a href="contact.php">Go to Contact Page</a>
    </div>
</body>
</html>
