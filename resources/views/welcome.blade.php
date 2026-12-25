<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แบบฟอร์มประวัติส่วนตัว</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            padding: 30px 16px;
            color: #333;
        }

        .form-container {
            background: #fff;
            max-width: 720px;
            margin: 0 auto;
            padding: 36px;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            font-size: 14px;
            margin-bottom: 28px;
        }

        fieldset {
            border: 1px solid #e3e6f0;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 22px;
        }

        legend {
            padding: 0 8px;
            font-weight: 700;
            color: #667eea;
            font-size: 16px;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .full {
            grid-column: 1 / -1;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 6px;
            color: #555;
            font-size: 14px;
            font-weight: 600;
        }

        .req::after {
            content: " *";
            color: #e53e3e;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="date"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }

        input:invalid:not(:placeholder-shown):not(:focus) {
            border-color: #e53e3e;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        .options {
            display: flex;
            flex-wrap: wrap;
            gap: 12px 20px;
        }

        .options label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: normal;
            cursor: pointer;
            margin: 0;
        }

        .hint {
            font-size: 12px;
            color: #888;
            margin-top: 4px;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 10px;
        }

        button {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }

        .btn-submit {
            background: #667eea;
            color: #fff;
        }

        .btn-submit:hover {
            background: #5a6fd6;
        }

        .btn-reset {
            background: #edf2f7;
            color: #555;
        }

        .btn-reset:hover {
            background: #e2e8f0;
        }

        button:active {
            transform: scale(0.98);
        }

        @media (max-width: 600px) {
            .grid {
                grid-template-columns: 1fr;
            }
            .form-container {
                padding: 24px;
            }
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>แบบฟอร์มประวัติส่วนตัว</h2>
        <p class="subtitle">กรุณากรอกข้อมูลให้ครบถ้วน ช่องที่มีเครื่องหมาย * จำเป็นต้องกรอก</p>

        <form action="/submit" method="post">
            @csrf

            <fieldset>
                <legend>ข้อมูลส่วนตัว</legend>
                <div class="grid">
                    <div class="form-group">
                        <label for="prefix" class="req">คำนำหน้า</label>
                        <select id="prefix" name="prefix" required>
                            <option value="">-- เลือก --</option>
                            <option value="mr">นาย</option>
                            <option value="mrs">นาง</option>
                            <option value="ms">นางสาว</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="first_name" class="req">ชื่อ</label>
                        <input type="text" id="first_name" name="first_name" placeholder="ชื่อจริง" required>
                    </div>

                    <div class="form-group">
                        <label for="last_name" class="req">นามสกุล</label>
                        <input type="text" id="last_name" name="last_name" placeholder="นามสกุล" required>
                    </div>

                    <div class="form-group">
                        <label for="nickname">ชื่อเล่น</label>
                        <input type="text" id="nickname" name="nickname" placeholder="ชื่อเล่น">
                    </div>

                    <div class="form-group">
                        <label for="birth_date" class="req">วันเกิด</label>
                        <input type="date" id="birth_date" name="birth_date" required>
                    </div>

                    <div class="form-group">
                        <label for="id_card">เลขบัตรประชาชน</label>
                        <input type="text" id="id_card" name="id_card" inputmode="numeric" maxlength="13" pattern="\d{13}" placeholder="13 หลัก">
                        <span class="hint">กรอกตัวเลข 13 หลัก ไม่ต้องใส่ขีด</span>
                    </div>

                    <div class="form-group full">
                        <label class="req">เพศ</label>
                        <div class="options">
                            <label><input type="radio" name="gender" value="male" required> ชาย</label>
                            <label><input type="radio" name="gender" value="female"> หญิง</label>
                            <label><input type="radio" name="gender" value="other"> ไม่ระบุ</label>
                        </div>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>ข้อมูลการติดต่อ</legend>
                <div class="grid">
                    <div class="form-group">
                        <label for="email" class="req">อีเมล</label>
                        <input type="email" id="email" name="email" placeholder="example@mail.com" required>
                    </div>

                    <div class="form-group">
                        <label for="phone" class="req">เบอร์โทรศัพท์</label>
                        <input type="tel" id="phone" name="phone" inputmode="tel" pattern="0\d{8,9}" placeholder="0812345678" required>
                        <span class="hint">ขึ้นต้นด้วย 0 ตามด้วยตัวเลข 9-10 หลัก</span>
                    </div>

                    <div class="form-group full">
                        <label for="line_id">LINE ID</label>
                        <input type="text" id="line_id" name="line_id" placeholder="ไม่บังคับ">
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>ที่อยู่</legend>
                <div class="grid">
                    <div class="form-group full">
                        <label for="address" class="req">บ้านเลขที่ / ถนน / ซอย</label>
                        <input type="text" id="address" name="address" placeholder="เช่น 123/4 ถนนสุขุมวิท" required>
                    </div>

                    <div class="form-group">
                        <label for="district" class="req">ตำบล / แขวง</label>
                        <input type="text" id="district" name="district" required>
                    </div>

                    <div class="form-group">
                        <label for="amphoe" class="req">อำเภอ / เขต</label>
                        <input type="text" id="amphoe" name="amphoe" required>
                    </div>

                    <div class="form-group">
                        <label for="province" class="req">จังหวัด</label>
                        <input type="text" id="province" name="province" required>
                    </div>

                    <div class="form-group">
                        <label for="zipcode" class="req">รหัสไปรษณีย์</label>
                        <input type="text" id="zipcode" name="zipcode" inputmode="numeric" pattern="\d{5}" maxlength="5" placeholder="10110" required>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>การศึกษาและการทำงาน</legend>
                <div class="grid">
                    <div class="form-group">
                        <label for="education" class="req">ระดับการศึกษาสูงสุด</label>
                        <select id="education" name="education" required>
                            <option value="">-- เลือก --</option>
                            <option value="high_school">มัธยมศึกษา</option>
                            <option value="vocational">ปวช. / ปวส.</option>
                            <option value="bachelor">ปริญญาตรี</option>
                            <option value="master">ปริญญาโท</option>
                            <option value="doctorate">ปริญญาเอก</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="faculty">คณะ / สาขา</label>
                        <input type="text" id="faculty" name="faculty" placeholder="เช่น วิศวกรรมศาสตร์">
                    </div>

                    <div class="form-group">
                        <label for="student_id">รหัสนิสิต / นักศึกษา</label>
                        <input type="text" id="student_id" name="student_id">
                    </div>

                    <div class="form-group">
                        <label for="occupation">อาชีพ</label>
                        <input type="text" id="occupation" name="occupation">
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>ความสนใจและข้อมูลเพิ่มเติม</legend>
                <div class="form-group" style="margin-bottom:16px">
                    <label>ความสนใจ (เลือกได้หลายข้อ)</label>
                    <div class="options">
                        <label><input type="checkbox" name="interests[]" value="sport"> กีฬา</label>
                        <label><input type="checkbox" name="interests[]" value="music"> ดนตรี</label>
                        <label><input type="checkbox" name="interests[]" value="game"> เกม</label>
                        <label><input type="checkbox" name="interests[]" value="travel"> ท่องเที่ยว</label>
                        <label><input type="checkbox" name="interests[]" value="cooking"> ทำอาหาร</label>
                        <label><input type="checkbox" name="interests[]" value="tech"> เทคโนโลยี</label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="message">ข้อมูลเพิ่มเติม / แนะนำตัวเอง</label>
                    <textarea id="message" name="message" placeholder="เล่าเกี่ยวกับตัวคุณสักเล็กน้อย..."></textarea>
                </div>
            </fieldset>

            <div class="actions">
                <button type="reset" class="btn-reset">ล้างข้อมูล</button>
                <button type="submit" class="btn-submit">ส่งข้อมูล</button>
            </div>
        </form>
    </div>

</body>
</html>
