<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>บันทึกข้อมูลพนักงาน</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.25);
            max-width: 520px;
            width: 100%;
            animation: fadeInUp 0.8s ease-out;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 40px;
            font-size: 30px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }
        h2::before {
            content: "👤";
            font-size: 36px;
        }
        .form-group {
            position: relative;
            margin-bottom: 35px;
        }
        label {
            position: absolute;
            left: 18px;
            top: 16px;
            color: #888;
            font-weight: 500;
            transition: all 0.3s ease;
            pointer-events: none;
            background: white;
            padding: 0 6px;
        }
        input[type="text"] {
            width: 100%;
            padding: 16px 18px;
            border: 2px solid #ddd;
            border-radius: 14px;
            font-size: 17px;
            transition: all 0.3s ease;
            outline: none;
            background: transparent;
        }
        input[type="text"]:focus,
        input[type="text"]:valid {
            border-color: #6a11cb;
            box-shadow: 0 0 0 4px rgba(106, 17, 203, 0.15);
        }
        input[type="text"]:focus ~ label,
        input[type="text"]:valid ~ label {
            top: -10px;
            font-size: 14px;
            color: #6a11cb;
            font-weight: 600;
        }

        /* --- ส่วนที่เพิ่มใหม่สำหรับจัดกลุ่มปุ่ม --- */
        .btn-group {
            display: flex;
            gap: 15px; /* ระยะห่างระหว่างปุ่ม */
            margin-top: 15px;
        }

        /* สไตล์พื้นฐานของปุ่ม */
        .btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 14px;
            font-size: 19px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s ease;
            color: white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* ปุ่มบันทึก (สีเดิม) */
        .btn-submit {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            box-shadow: 0 8px 25px rgba(106, 17, 203, 0.3);
        }
        .btn-submit:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 35px rgba(106, 17, 203, 0.4);
        }

        /* ปุ่มล้างข้อมูล (สีแดงส้ม) */
        .btn-reset {
            background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
            box-shadow: 0 8px 25px rgba(255, 65, 108, 0.3);
        }
        .btn-reset:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 35px rgba(255, 65, 108, 0.4);
        }
        
        .btn:active {
            transform: translateY(0);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 30px;
            color: #6a11cb;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .back-link:hover {
            color: #2575fc;
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .container { padding: 40px 25px; }
            h2 { font-size: 26px; }
            /* บนมือถือให้ปุ่มเรียงแนวตั้ง */
            .btn-group { flex-direction: column; } 
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>แบบฟอร์มบันทึกข้อมูล</h2>
        <form action="insertData.php" method="post">
            <div class="form-group">
                <input type="text" name="fname" id="fname" required>
                <label for="fname">ชื่อพนักงาน</label>
            </div>
            <div class="form-group">
                <input type="text" name="lname" id="lname" required>
                <label for="lname">นามสกุลพนักงาน</label>
            </div>
            
            <div class="btn-group">
                <input type="submit" value="💾 บันทึก" class="btn btn-submit">
                <input type="reset" value="🧹 ล้างข้อมูล" class="btn btn-reset">
            </div>

        </form>
        <a href="index.php" class="back-link">← กลับหน้าแรก</a>
    </div>
</body>
</html>