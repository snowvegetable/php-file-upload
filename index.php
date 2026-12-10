<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        body {
            font-family: sans-serif;
            max-width: 600px;
            margin: 50px auto;
        }

        #progress {
            width: 100%;
            height: 20px;
        }

        #result {
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <h1>圖片上傳</h1>

    <form id="uploadForm">
        <input
            type="file" ,
            name="images[]"
            accept="image/jpeg,image/png,image/webp"
            multiple
            required>

        <button type="submit">開始上傳</button>
    </form>

    <h3>上傳進度</h3>

    <progress id="progress" value="0" max="100"></progress>

    <p id="percentage">0%</p>

    <div id="result"></div>

    <script>
        const form = document.getElementById("uploadForm");
        const progress = document.getElementById("progress");
        const percentage = document.getElementById("percentage");
        const result = document.getElementById("result");

        form.addEventListener('submit', (event) => {
            event.preventDefault();

            const formData = new FormData(form);

            const xhr = new XMLHttpRequest();

            xhr.open('POST', 'upload.php');

            // 監聽上傳進度
            xhr.upload.addEventListener('progress', (event) => {
                if (!event.lengthComputable) return;

                const percent = Math.round(event.loaded / event.total * 100);

                progress.value = percent;
                percentage.textContent = `${percent}%`;
            });

            // 監聽請求完成
            xhr.addEventListener('load', () => {
                try {
                    const data = JSON.parse(xhr.responseText);
                    result.textContent = data.message;

                    if (!data.success) return;

                    console.log(data.files);
                } catch (error) {
                    result.textContent = '伺服器回傳格式錯誤';
                }
            })

            xhr.addEventListener('error', () => {
                result.textContent = '網路請求失敗';
            })

            xhr.send(formData);
        });
    </script>
</body>

</html>