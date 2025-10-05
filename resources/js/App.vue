<template>
  <v-app>
    <v-main>
      <v-container>
        <div>
          <v-sheet class="d-flex mb-3">
            <div class="text-h4 me-auto mb-5">Task To-Do</div>
            <v-btn variant="tonal" @click="addTaskForm">
              <v-icon>mdi-plus</v-icon>
              Add Task
            </v-btn>
          </v-sheet>
        </div>

        <div class="filter-w mb-3">
          <v-select
            v-model="filter"
            :items="projects"
            item-value="id"
            item-title="name"
            variant="underlined"
            label="Filter by Project"
            clearable
            />
        </div>

        <v-card>
          <v-card-text>
            <table class="table">
              <thead>
                <tr>
                  <th style="width:40px;"></th>
                  <th>Project</th>
                  <th>Task</th>
                  <th>Priority</th>
                  <th>Action</th>
                </tr>
              </thead>

              <Draggable
                v-model="tasks"
                tag="tbody"
                item-key="id"
                handle=".drag-handle"
                :animation="200"
                :force-fallback="true"
                ghost-class="drag-ghost"
                chosen-class="drag-chosen"
                @update:modelValue="onUpdateOrder"
              >
                <template #item="{ element: elem }">
                  <tr :key="elem.id">
                    <td class="drag-handle">
                      <v-icon size="16">mdi-drag</v-icon>
                    </td>
                    <td>{{ elem.projects?.[0]?.name }}</td>
                    <td>{{ elem.name }}</td>
                    <td>{{ elem.priority }}</td>
                    <td>
                      <v-btn size="small" variant="text" @click="updateTask(elem)">
                        <v-icon>mdi-pencil</v-icon>
                      </v-btn>
                      <v-btn size="small" variant="text" color="error" @click="deleteTask(elem)">
                        <v-icon>mdi-delete</v-icon>
                      </v-btn>
                    </td>
                  </tr>
                </template>
              </Draggable>
            </table>
          </v-card-text>
        </v-card>

        <v-dialog v-model="modal.state" max-width="500" persistent>
          <v-card :title="modal.title">
            <v-card-text>
              <v-combobox
                v-model="taskVal.proj"
                :items="projects"
                item-value="id"
                item-title="name"
                label="Select or Enter New Project Name"
                @update:search="search = $event"
              />

              <v-text-field
                v-model="taskVal.name"
                label="Enter task here"
              />

              <v-select
                v-model="taskVal.priority"
                :items="priorityOptions"
                label="Priority"
                density="comfortable"
              />
            </v-card-text>
            <v-card-actions>
              <v-spacer />
              <v-btn @click="modalClose">
                Cancel
              </v-btn>
              <v-btn @click="modalSubmit" variant="tonal" color="success">
                <v-icon>mdi-content-save-outline</v-icon>
                Submit
              </v-btn>
            </v-card-actions>
          </v-card>
        </v-dialog>

        <v-dialog v-model="confirm.state" max-width="400" persistent>
          <v-card
            :title="confirm.title"
          >
            <v-card-text v-html="confirm.message" />
            <template v-slot:actions>
              <v-spacer></v-spacer>

              <v-btn @click="confirm.state = false">
                Cancel
              </v-btn>

              <v-btn @click="confirmSubmit" variant="tonal" color="error">
                Confirm
              </v-btn>
            </template>
          </v-card>
        </v-dialog>
        <v-snackbar
          v-model="snack.show"
          vertical
          :timeout="snack.timeout"
          :color="snack.type"
        >
          <span v-html="snack.msg"></span>
        </v-snackbar>
      </v-container>
    </v-main>
  </v-app>
</template>

<script setup>
import { ref, reactive, watch, onMounted } from 'vue'
import axios from 'axios'
import Draggable from 'vuedraggable' 

const projects = ref([])
const tasks = ref([])

const taskVal = reactive({ proj: null, name: '' })
const filter = ref(null)
const search = ref('')
const priorityOptions = ref([1])

const modal = reactive({ state: false, title: '' })
const snack = reactive({ show: false, timeout: 2000 })

const confirm = reactive({ state: false })
const deleteId = ref([])

onMounted(() => {
  fetchProjects()
  fetchTasks()
})

watch(filter, () => {
  fetchTasks()
})

const fetchProjects = async () => {
  try {
    const { data } = await axios.post('/projects/fetch')
    projects.value = Array.isArray(data) ? data : []
  } catch (e) {
    console.error('Failed to load projects', e)
  }
}

const fetchTasks = async () => {
  try {
    const { data } = await axios.post('/tasks/fetch', { filter: filter.value })
    tasks.value = Array.isArray(data.data) ? data.data : []
  } catch (e) {
    console.error('Failed to load tasks', e)
  }
}

const taskCounter = async () => {
  const { data } = await axios.post('/tasks/fetch')
  const maxPrio = data.data.length + 1
  priorityOptions.value = Array.from({ length: maxPrio }, (_, i) => i + 1)

  return maxPrio
}

const onUpdateOrder = async (newList) => {
  let sort;
  let params;
 
  if (filter.value == null) {
    params = {
      type: 'all',
      sort: newList.map(t => t.id)
    }
  } else {
    params = {
      type: 'byproject',
      sort: newList.map((t, i) => ({ id: t.id, priority: t.priority }))
    }
  }

  const { data } = await axios.post('/tasks/sort', params)

  Object.assign(snack, {
    show: true,
    type: data.type,
    msg: data.msg,
  })

  fetchTasks()
}

const addTaskForm = async () => {
  const maxPrio = await taskCounter()
  
  Object.assign(taskVal, {
    proj: null,
    name: null,
    priority: maxPrio,
    type: 'add'
  })
  
  Object.assign(modal, {
    title: 'Add New Task',
    state: true,
  })
}

const updateTask = (elem) => {
  taskCounter()

  Object.assign(modal, {
    title: 'Update Task',
    state: true,
  })

  Object.assign(taskVal, {
    proj: elem.projects?.[0]?.id,
    name: elem.name,
    priority: elem.priority,
    id: elem.id,
    type: 'edit',
  })
}

const deleteTask = (elem) => {
  Object.assign(confirm, {
    title: 'Delete Task',
    message: 'Click confirm button to delete task:<br><b>' + elem.name + '</b>',
    state: true
  })

  deleteId.value = elem
}

const modalSubmit = async () => {
  const endpoint = taskVal.type === 'edit' ? '/tasks/edit' : '/tasks/add'

  const params = {
    name: taskVal.name,
    proj: taskVal.proj.id ?? taskVal.proj,
    priority: taskVal.priority,
    ...(taskVal.type === 'edit' ? { id: taskVal.id } : {}),
  }

  const { data } = await axios.post(endpoint, params)

  Object.assign(snack, {
    show: true,
    type: data.type,
    msg: data.msg,
  })
  
  modalClose()
}

const confirmSubmit = async () => {
  const { data } = await axios.get('/tasks/delete/' + deleteId.value.id)

  Object.assign(snack, {
    show: true,
    type: data.type,
    msg: data.msg,
  })

  Object.assign(confirm, {
    title: '',
    message: '',
    state: false
  })

  fetchTasks()
}

const modalClose = () => {
  taskVal.name = ''
  taskVal.proj = null
  
  modal.state = false

  fetchTasks()
}
</script>

<style scoped>
.table { width: 100%; border-collapse: collapse; }
.table th, .table td { padding: 10px 12px; border-bottom: 1px solid #e0e0e0; vertical-align: middle; text-align: left; }
.drag-handle { cursor: grab; user-select: none; width: 40px; text-align: center; }
.drag-handle * { pointer-events: none; }
.drag-chosen { opacity: 0.9; }
.drag-ghost  { opacity: 0.6; background: #f2f2f2; }
.filter-w { width:  250px; }
</style>
