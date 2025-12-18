<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Portfolio Manager</title>
    <style>
        /* GENERAL STYLING */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f9f9f9;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }

        header, footer {
            background: #1e90ff;
            color: #fff;
            padding: 20px 10px;
            text-align: center;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        footer {
            margin-top: 40px;
        }

        header h1 {
            margin-bottom: 10px;
            font-size: 2rem;
            letter-spacing: 1px;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            margin: 0 15px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        nav a:hover {
            text-decoration: underline;
            color: #ffd700;
        }

        h2 {
            color: #1e90ff;
            margin-bottom: 20px;
        }

        /* FORM STYLING */
        form {
            background: #fff;
            padding: 20px 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            max-width: 500px;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 500;
        }

        input[type="text"],
        input[type="email"],
        input[type="file"],
        textarea {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="file"]:focus,
        textarea:focus {
            border-color: #1e90ff;
            outline: none;
        }

        input[type="submit"] {
            background: #1e90ff;
            color: #fff;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        input[type="submit"]:hover {
            background: #005cbf;
        }

        /* MESSAGES */
        .error {
            background: #ffdddd;
            color: #d8000c;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .success {
            background: #ddffdd;
            color: #4f8a10;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        /* STUDENT TABLE / CARDS */
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        table th, table td {
            padding: 12px 15px;
            text-align: left;
        }

        table th {
            background: #1e90ff;
            color: #fff;
        }

        table tr:nth-child(even) {
            background: #f4f4f4;
        }

        table tr:hover {
            background: #e0f0ff;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            table tr {
                margin-bottom: 15px;
            }

            table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }

            table td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: calc(50% - 30px);
                font-weight: 600;
                text-align: left;
            }

            nav a {
                display: block;
                margin: 5px 0;
            }
        }
    </style>
</head>
<body>
<header>
    <h1>Wel-come to Seraj Portfolio Manager</h1>
    <nav>
        <a href="index.php">Home</a> |
        <a href="add_student.php">Add Student Info</a> |
        <a href="upload.php">Upload Portfolio File</a> |
        <a href="students.php">View Students</a>
    </nav>
</header>
<hr>
