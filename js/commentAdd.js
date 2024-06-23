console.log("commentAdd.js is loaded");
console.log("Book ID:", bookId);

document.addEventListener("DOMContentLoaded", function () {
  const commentAddForm = document.getElementById("commentAddForm");
  const commentText = document.getElementById("commentText");
  const commentStatus = document.getElementById("commentStatus");

  if (commentAddForm) {
    commentAddForm.addEventListener("submit", function (e) {
      e.preventDefault();
      console.log("Form submitted");

      const text = commentText.value.trim();
      if (text === "") {
        Swal.fire({
          icon: "error",
          title: "Error",
          text: "Please enter a comment",
        });
        return;
      }

      const bookId = getBookId();

      const formData = new FormData();
      formData.append("bookId", bookId);
      formData.append("text", text);

      fetch("submitComment.php", {
        method: "POST",
        body: formData,
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            Swal.fire({
              icon: "success",
              title: "Comment added successfully",
              text: "Awaiting admin approval",
            });
          } else {
            commentStatus.textContent =
              "Error submitting comment: " + data.message;
          }
        })
        .catch((error) => {
          console.error("Error:", error);
          commentStatus.textContent =
            "Errors submitting comment: " + error.message;
        });
    });
  }
  function getBookId() {
    return bookId;
  }
});
