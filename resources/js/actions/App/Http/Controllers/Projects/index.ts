import ProjectController from './ProjectController'
import Files from './Files'
import Boards from './Boards'
const Projects = {
    ProjectController: Object.assign(ProjectController, ProjectController),
Files: Object.assign(Files, Files),
Boards: Object.assign(Boards, Boards),
}

export default Projects