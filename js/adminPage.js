document.addEventListener("DOMContentLoaded", function () {
  const manageAuthorsBtn = document.getElementById("manageAuthorsBtn");
  const manageBooksBtn = document.getElementById("manageBooksBtn");
  const manageCategoriesBtn = document.getElementById("manageCategoriesBtn");
  const manageCommentsBtn = document.getElementById("manageCommentsBtn");

  const authorSection = document.getElementById("authorSection");
  const bookSection = document.getElementById("bookSection");
  const categorySection = document.getElementById("categorySection");
  const commentSection = document.getElementById("commentSection");

  const sections = [
    authorSection,
    bookSection,
    categorySection,
    commentSection,
  ];

  function hideAllSections() {
    sections.forEach((section) => section.classList.add("d-none"));
  }

  if (manageAuthorsBtn) {
    manageAuthorsBtn.addEventListener("click", function () {
      console.log("authors");
      hideAllSections();
      authorSection.classList.toggle("d-none");
    });
  }

  if (manageBooksBtn) {
    manageBooksBtn.addEventListener("click", function () {
      console.log("books");
      hideAllSections();
      bookSection.classList.toggle("d-none");
    });
  }

  if (manageCategoriesBtn) {
    manageCategoriesBtn.addEventListener("click", function () {
      console.log("categories");
      hideAllSections();
      categorySection.classList.toggle("d-none");
    });
  }

  if (manageCommentsBtn) {
    manageCommentsBtn.addEventListener("click", function () {
      console.log("comments");
      hideAllSections();
      commentSection.classList.toggle("d-none");
    });
  }
});
