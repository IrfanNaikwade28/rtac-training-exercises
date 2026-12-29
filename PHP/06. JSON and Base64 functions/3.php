<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Base64 Image Upload</title>
</head>
<body>

    <h2>Upload Image</h2>

    <input type="file" id="image" accept="image/*">

    <button id="upload">Upload</button>

    <br><br>

    <img id="preview" width="300" alt="Preview">

    <script>
        const input = document.getElementById("image");
        const button = document.getElementById("upload");
        const preview = document.getElementById("preview");

        let base64Image = "";

        // Select image and convert to Base64
        input.addEventListener("change", () => {
            const file = input.files[0];

            if (!file) return;

            const reader = new FileReader();

            reader.onload = () => {
                base64Image = reader.result;
                preview.src = base64Image;
            };

            reader.readAsDataURL(file);
        });

        // Send Base64 to PHP
        button.addEventListener("click", async () => {
            if (!base64Image) {
                alert("Select an image first");
                return;
            }

            const response = await fetch("upload.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    image: base64Image
                })
            });

            const result = await response.json();
            console.log(result);
        });
    </script>

</body>
</html>
