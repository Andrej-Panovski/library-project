const manageAuthorsBtn = document.getElementById("manageAuthorsBtn");
const manageBooksBtn = document.getElementById("manageBooksBtn");
const manageCategoriesBtn = document.getElementById("manageCategoriesBtn");
const manageCommentsBtn = document.getElementById("manageCommentsBtn");

const authorSection = document.getElementById("authorSection");
const bookSection = document.getElementById("bookSection");
const categorySection = document.getElementById("categorySection");

const sections = [authorSection, bookSection, categorySection];

function hideAllSections() {
  sections.forEach((section) => section.classList.add("d-none"));
}

manageAuthorsBtn.addEventListener("click", function () {
  hideAllSections();
  authorSection.classList.toggle("d-none");
});

manageBooksBtn.addEventListener("click", function () {
  hideAllSections();
  bookSection.classList.toggle("d-none");
});

manageCategoriesBtn.addEventListener("click", function () {
  hideAllSections();
  categorySection.classList.toggle("d-none");
});
