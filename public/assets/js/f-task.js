class Task {
	constructor(id, createdBy, type, time, column, dueDate, createdDate, priority, assignee, tags, status, project, comments, attachments) {
		this.id = id;
		this.createdBy = createdBy;
		this.type = type;
		this.time = time;
		this.column = column;
		this.dueDate = dueDate;
		this.createdDate = createdDate;
		this.priority = priority;
		this.assignee = assignee;
		this.tags = tags;
		this.status = status;
		this.project = project;
		this.comments = comments;
		this.attachments = attachments;
	}
}

class TaskManager {
	constructor() {
		this.tasks = [];
	}
	addTask(task) {
		this.tasks.push(task);
	}
	getTaskById(taskId) {
		return this.tasks.find((task) => task.id === taskId);
	}
}

const taskManager = new TaskManager();
let draggedElement = null;

const allowDrop = (event) => event.preventDefault();
const drag = (event) => (draggedElement = event.target);

const drop = (event) => {
	event.preventDefault();
	if (!draggedElement) return;

	const targetColumn = event.target.closest(".col");
	if (!targetColumn) return;

	const mouseY = event.clientY;
	const columnCards = Array.from(targetColumn.getElementsByClassName("card"));
	let targetCard = null;

	for (const card of columnCards) {
		const cardRect = card.getBoundingClientRect();
		if (mouseY < cardRect.top + cardRect.height / 2) {
			targetCard = card;
			break;
		}
	}

	!targetCard
		? targetColumn.appendChild(draggedElement)
		: targetColumn.insertBefore(draggedElement, targetCard);

	const taskId = parseInt(draggedElement.id.split("-")[1]);
	const task = taskManager.getTaskById(taskId);
	task.column = targetColumn.id;

	draggedElement = null;
	updateTaskCounts();
};

const createTaskCard = (task) => {
	const taskCard = document.createElement("div");
	taskCard.classList.add("card", "shadow-sm");
	taskCard.draggable = true;
	taskCard.id = `task-${task.id}`;
	taskCard.addEventListener("dragstart", drag);

	const [firstName, lastName] = task.assignee.name.split(" ");

	taskCard.innerHTML = `
      <div class="card-header p-2 bg-white border-0">
        <span class="badge bg-light text-dark">${getTaskShortcut(task)}</span>
        <span class="badge bg-light text-dark">${task.priority.level}</span>
      </div>
      <div class="card-body px-2 py-0">
        <p class="m-0"><strong>Created By:</strong> ${task.createdBy}</p>
        <p class="m-0"><strong>Type:</strong> ${task.type}</p>
        <p class="m-0"><strong>Time:</strong> ${task.time}</p>
      </div>
      <div class="card-footer-icons">
        <button class="btn-icon" onclick="openDetailsModal(${task.id})">
          <i class="fa fa-arrow-right"></i>
        </button>
			<button class="btn-icon" onclick="openStatusModal(${task.id})">
			<i class="fa fa-exchange-alt"></i>
			</button>
	<button class="btn-icon" onclick="window.location.href='followup_history.html'">
  <i class="fa fa-history"></i>
</button>


        <button class="btn-icon">
          <i class="fa fa-comment me-1"></i> <span>${task.comments.length}</span>
        </button>
		
      </div>
    `;
	return taskCard;
};

/* Modal 1 */
const openDetailsModal = (taskId) => {
	const task = taskManager.getTaskById(taskId);
	document.getElementById("expectedDate").value = task.dueDate.split("T")[0];
	document.getElementById("scheduledDate").value = "";
	document.getElementById("callType").value = "";
	new bootstrap.Modal(document.getElementById("modalDetails")).show();
};

/* Modal 2 */
const openStatusModal = () => {
	new bootstrap.Modal(document.getElementById("modalStatus")).show();
};

const updateTaskCounts = () => {
	const columns = ["buy-column", "waiting-column", "switchoff-column", "pending-column", "received-column"];
	columns.forEach((columnId) => {
		const column = document.getElementById(columnId);
		const taskCards = column.getElementsByClassName("card");
		column.querySelector("h2 span").textContent = taskCards.length;
	});
};

const getTaskShortcut = (task) => {
	const projectName = task.project.name;
	return projectName.split(" ").length === 1
		? projectName.toUpperCase().substring(0, 3) + "-" + task.id
		: projectName.split(" ").map((word) => word[0]).join("") + "-" + task.id;
};

const renderTasks = (tasks) => {
	const columns = ["buy-column", "waiting-column", "switchoff-column", "pending-column", "received-column"];
	columns.forEach((columnId) => {
		const column = document.getElementById(columnId);
		const cards = column.querySelectorAll(".card");
		cards.forEach((card) => card.remove());
	});

	tasks.forEach((task) => {
		const column = document.getElementById(task.column);
		const taskCard = createTaskCard(task);
		column.appendChild(taskCard);
	});

	updateTaskCounts();
};

/* Demo tasks */
const demoTasks = [
	{
		id: 1,
		createdBy: "Alice Johnson",
		type: "Purchase Order",
		time: "10:30 AM",
		status: "Pending",
		column: "buy-column",
		priority: { level: "High", value: 1 },
		assignee: { id: 101, name: "Alice Johnson" },
		dueDate: "2024-11-25T00:00:00Z",
		createdDate: "2024-11-15T00:00:00Z",
		tags: [],
		project: { id: 1, name: "Operation Zenith Sunrise" },
		comments: [{}, {}],
		attachments: [],
	},

];

demoTasks.forEach(task =>
	taskManager.addTask(new Task(
		task.id, task.createdBy, task.type, task.time, task.column,
		task.dueDate, task.createdDate, task.priority, task.assignee,
		task.tags, task.status, task.project, task.comments, task.attachments
	))
);

renderTasks(taskManager.tasks);