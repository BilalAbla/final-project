const todoInput = document.getElementById("todo-input");
const addBtn = document.getElementById("add-btn");
const deleteAllBtn = document.getElementById("delete-all-btn");
const todoList = document.getElementById("todo-list");
const themeToggle = document.getElementById("theme-toggle");

addBtn.addEventListener("click", addTask);
deleteAllBtn.addEventListener("click", () => todoList.innerHTML = "");
themeToggle.addEventListener("click", toggleTheme);

function addTask() {
    const taskText = todoInput.value.trim();
    if (taskText === "") return;

    const li = document.createElement("li");

    const taskSpan = document.createElement("span");
    taskSpan.textContent = taskText;

    const actions = document.createElement("div");
    actions.classList.add("task-actions");

    const completeBtn = document.createElement("button");
    completeBtn.textContent = "Complete";
    completeBtn.addEventListener("click", () => {
        taskSpan.classList.toggle("completed");
    });

    const editBtn = document.createElement("button");
    editBtn.textContent = "Edit";
    editBtn.addEventListener("click", () => {
        // Replace task text with an input field for inline editing
        const input = document.createElement("input");
        input.type = "text";
        input.value = taskSpan.textContent;
        li.replaceChild(input, taskSpan);
        input.focus();

        // Save changes on blur or Enter key
        input.addEventListener("blur", () => {
            if (input.value.trim() !== "") {
                taskSpan.textContent = input.value.trim();
            }
            li.replaceChild(taskSpan, input);
        });

        input.addEventListener("keydown", (e) => {
            if (e.key === "Enter") {
                input.blur();
            }
            if (e.key === "Escape") {
                li.replaceChild(taskSpan, input);
            }
        });
    });

    const deleteBtn = document.createElement("button");
    deleteBtn.textContent = "Delete";
    deleteBtn.addEventListener("click", () => li.remove());

    actions.appendChild(completeBtn);
    actions.appendChild(editBtn);
    actions.appendChild(deleteBtn);

    li.appendChild(taskSpan);
    li.appendChild(actions);

    todoList.appendChild(li);
    todoInput.value = "";
}

function toggleTheme() {
    document.body.classList.toggle("dark");
    themeToggle.textContent = document.body.classList.contains("dark") ? "Light Mode" : "Dark Mode";
}
