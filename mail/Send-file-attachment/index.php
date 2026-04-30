<?php
// index.php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = '';

function clean_text($string)
{
    $string = trim($string);
    $string = stripslashes($string);
    $string = htmlspecialchars($string);
    return $string;
}

if(isset($_POST["submit"]))
{
    $programming_languages = '';
    if(isset($_POST["programming_languages"])) {
        foreach($_POST["programming_languages"] as $row)
        {
            $programming_languages .= $row . ', ';
        }
    }
    
    // Limit string length for the table display
    $display_languages = substr($programming_languages, 0, 100); 
    
    $path = 'upload/' . $_FILES["resume"]["name"];
    move_uploaded_file($_FILES["resume"]["tmp_name"], $path);
    
    $message_body = '
        <h3 align="center">Programmer Details</h3>
        <table border="1" width="100%" cellpadding="5" cellspacing="5" style="border-collapse: collapse;">
            <tr><td width="30%">Name</td><td width="70%">'.$_POST["name"].'</td></tr>
            <tr><td width="30%">Address</td><td width="70%">'.$_POST["address"].'</td></tr>
            <tr><td width="30%">Email Address</td><td width="70%">'.$_POST["email"].'</td></tr>
            <tr><td width="30%">Languages</td><td width="70%">'.$display_languages.'</td></tr>
            <tr><td width="30%">Experience</td><td width="70%">'.$_POST["experience"].'</td></tr>
            <tr><td width="30%">Phone</td><td width="70%">'.$_POST["mobile"].'</td></tr>
            <tr><td width="30%">Info</td><td width="70%">'.$_POST["additional_information"].'</td></tr>
        </table>
    ';

    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';

    $mail = new PHPMailer;
    $mail->IsSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->Port = 587;
    $mail->SMTPAuth = true;
    $mail->Username = 'fazahoti58@gmail.com'; 
    $mail->Password = 'pwid ftop nrer dptz'; 
    $mail->SMTPSecure = 'tls';
    
    $mail->From = $_POST["email"];
    $mail->FromName = $_POST["name"];
    $mail->AddAddress('fazahoti58@gmail.com', 'Webslesson');
    $mail->WordWrap = 50;
    $mail->IsHTML(true);
    $mail->AddAttachment($path);
    $mail->Subject = 'Application for Programmer Registration';
    $mail->Body = $message_body;

    if($mail->Send())
    {
        $message = '<div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg border border-green-200" role="alert">Application Successfully Submitted</div>';
        unlink($path);
    }
    else
    {
        $message = '<div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg border border-red-200" role="alert">There was an error sending your application.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration | PHPMailer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen py-12 px-4">

    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-slate-800">Programmer Registration</h2>
            <p class="text-slate-500 mt-2">Submit your details and resume to join our database.</p>
        </div>

        <?php if($message !== '') echo $message; ?>

        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 overflow-hidden border border-slate-100">
            <form method="post" enctype="multipart/form-data" class="p-8 md:p-12">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Full Name</label>
                            <input type="text" name="name" placeholder="e.g. Alex Rivera" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all outline-none text-slate-600" required />
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Address</label>
                            <textarea name="address" placeholder="Residential address" rows="2" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all outline-none text-slate-600" required></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Email Address</label>
                            <input type="email" name="email" placeholder="alex@example.com" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all outline-none text-slate-600" required />
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Programming Languages</label>
                            <select name="programming_languages[]" multiple class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all outline-none text-slate-600 h-44 custom-scrollbar" required>
                                <option value=".NET">.NET</option>
                                <option value="Android">Android</option>
                                <option value="C++">C++</option>
                                <option value="CSS">CSS</option>
                                <option value="HTML 5">HTML 5</option>
                                <option value="Java Script">JavaScript</option>
                                <option value="MySQL">MySQL</option>
                                <option value="PHP">PHP</option>
                                <option value="Ruby on Rails">Ruby on Rails</option>
                                <option value="React">React</option>
                                <option value="Tailwind">Tailwind CSS</option>
                            </select>
                            <span class="text-[11px] text-slate-400 mt-2 block">Tip: Hold Ctrl/Cmd to select multiple options.</span>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Experience Level</label>
                            <select name="experience" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all outline-none text-slate-600 appearance-none" required>
                                <option value="">Choose an option</option>
                                <option value="0-1 years">0-1 years (Junior)</option>
                                <option value="2-3 years">2-3 years (Mid)</option>
                                <option value="4-5 years">4-5 years (Senior)</option>
                                <option value="10 or more years">10+ years (Lead)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Mobile Number</label>
                            <input type="text" name="mobile" placeholder="+1 (555) 000-0000" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all outline-none text-slate-600" pattern="\d*" required />
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Resume Upload (PDF/DOC)</label>
                            <div class="relative">
                                <input type="file" name="resume" accept=".doc,.docx, .pdf" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all cursor-pointer" required />
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Additional Information</label>
                            <textarea name="additional_information" placeholder="Tell us about your career goals..." rows="6" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all outline-none text-slate-600" required></textarea>
                        </div>
                    </div>
                </div>

                <div class="mt-12 pt-8 border-t border-slate-100 flex justify-center">
                    <button type="submit" name="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-12 rounded-2xl shadow-lg shadow-blue-200 transition-all active:scale-95">
                        Submit Application
                    </button>
                </div>
            </form>
        </div>

        <p class="text-center text-slate-400 text-xs mt-8">Powered by PHPMailer & Tailwind CSS</p>
    </div>

</body>
</html>
