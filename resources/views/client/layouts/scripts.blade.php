    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>

    <!-- Popper.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    <script>
    // Create an instance of Notyf
    var notyf = new Notyf();

    document.getElementById('search-btn-ip').addEventListener('click', function(event) {
        // Prevent the default form submission
        event.preventDefault();

        var inputValue = document.querySelector('input[name="input"]').value;
        var form = document.getElementById('infoForm');

        // Get the CSRF token value from the form
        var csrfToken = form.querySelector('input[name="_token"]').value;
        console.log(csrfToken);

        // Set the CSRF token in the form data
        var csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = csrfToken;
        form.appendChild(csrfInput);

        // Update the form action
        form.action = "{{ route('client.info.get') }}" + "/" + inputValue;

        // Submit the form
        form.submit();
    });
    document.addEventListener('DOMContentLoaded', function () {
        var copyButton = document.getElementById('copyButton');
        var clientIp = document.getElementById('clientIp');

        // Initialize Notyf
        var notyf = new Notyf();

        function copyToClipboard() {
            // Get the text to copy
            var textToCopy = clientIp.textContent.trim();

            // Create a temporary textarea to copy the text
            var tempTextArea = document.createElement('textarea');
            tempTextArea.value = textToCopy;
            document.body.appendChild(tempTextArea);

            // Select and copy the text
            tempTextArea.select();
            document.execCommand('copy');

            // Remove the temporary textarea
            document.body.removeChild(tempTextArea);

            // Show success message with Notyf
            notyf.success('&nbsp; کپی شد &nbsp;');
        }

        // Add click event listener to both the copy button and the h1 element
        clientIp.addEventListener('click', copyToClipboard);
    });
</script>


