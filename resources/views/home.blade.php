<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NSFW Detector</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-6 rounded-xl shadow-md w-full max-w-md">
        <h1 class="text-2xl font-bold text-center mb-6">NSFW Image Detector</h1>

        <!-- Image Upload Form -->
        <form id="nsfwForm" action="{{ route('detect') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
            @csrf
            <div class="flex items-center gap-2">
                <input type="file" id="imageInput" name="image" accept="image/*" class="border rounded p-2 flex-1" required>
                <button type="button" id="removeBtn" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition hidden">Remove</button>
            </div>
            <button type="submit" class="bg-blue-500 text-white py-2 rounded hover:bg-blue-600 transition">Detect</button>
            <p id="waitText" class="text-gray-500 text-sm hidden">⏳ Wait... detecting</p>
        </form>

        <!-- Result Box -->
        <div id="resultBox" class="mt-6 p-4 bg-gray-50 rounded hidden">
            <h2 class="font-semibold text-lg mb-3">Detection Result:</h2>
            
            <p id="finalVerdict" class="font-bold text-xl mb-3"></p>
            
            <p class="mb-2"><span class="font-semibold">Final NSFW Score:</span> <span id="nsfwScore"></span></p>
            
            <div id="categories" class="space-y-2"></div>
        </div>
    </div>

    <script>
        const form = document.getElementById('nsfwForm');
        const imageInput = document.getElementById('imageInput');
        const removeBtn = document.getElementById('removeBtn');
        const waitText = document.getElementById('waitText');
        const resultBox = document.getElementById('resultBox');
        const finalVerdict = document.getElementById('finalVerdict');
        const nsfwScoreEl = document.getElementById('nsfwScore');
        const categoriesDiv = document.getElementById('categories');

        // Show/hide Remove button based on file selection
        imageInput.addEventListener('change', () => {
            if(imageInput.files.length > 0){
                removeBtn.classList.remove('hidden');
            } else {
                removeBtn.classList.add('hidden');
            }
        });

        // Remove image button clears file and hides itself
        removeBtn.addEventListener('click', () => {
            imageInput.value = '';
            removeBtn.classList.add('hidden');
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            // Show wait text
            waitText.classList.remove('hidden');
            resultBox.classList.add('hidden');
            finalVerdict.textContent = "";
            nsfwScoreEl.textContent = "";
            categoriesDiv.innerHTML = "";

            const formData = new FormData(form);

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const data = await response.json();

                // Hide wait text
                waitText.classList.add('hidden');
                resultBox.classList.remove('hidden');

                if(data.status && data.nsfw_score !== undefined) {
                    const score = data.nsfw_score;
                    nsfwScoreEl.textContent = (score*100).toFixed(1) + "%";

                    // Final verdict
                    if(score < 0.1){
                        finalVerdict.textContent = "✅ Safe for Work";
                        finalVerdict.classList.add("text-green-600");
                        finalVerdict.classList.remove("text-red-600");
                    } else {
                        finalVerdict.textContent = "⚠️ Not Safe for Work";
                        finalVerdict.classList.add("text-red-600");
                        finalVerdict.classList.remove("text-green-600");
                    }

                    // Display categories
                    categoriesDiv.innerHTML = "";
                    for(const [key, value] of Object.entries(data.categories)){
                        const barWidth = Math.min(value * 100, 100);
                        const categoryEl = document.createElement('div');
                        categoryEl.innerHTML = `
                            <div class="flex justify-between text-sm mb-1">
                                <span>${key.replace(/_/g,' ')}</span>
                                <span>${(value*100).toFixed(1)}%</span>
                            </div>
                            <div class="bg-gray-200 h-2 rounded">
                                <div class="bg-blue-500 h-2 rounded" style="width:${barWidth}%"></div>
                            </div>
                        `;
                        categoriesDiv.appendChild(categoryEl);
                    }

                } else {
                    finalVerdict.textContent = "⚠️ Unable to determine";
                    finalVerdict.classList.add("text-yellow-600");
                }

            } catch (err) {
                waitText.classList.add('hidden');
                resultBox.classList.remove('hidden');
                finalVerdict.textContent = "⚠️ Error";
                finalVerdict.classList.add("text-red-600");
                nsfwScoreEl.textContent = "";
                categoriesDiv.innerHTML = err.message;
            }
        });
    </script>

</body>
</html>
