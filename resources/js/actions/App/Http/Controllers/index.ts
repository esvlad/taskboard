import Profile from './Profile'
import Users from './Users'
import Files from './Files'
import Comments from './Comments'
import Projects from './Projects'
const Controllers = {
    Profile: Object.assign(Profile, Profile),
Users: Object.assign(Users, Users),
Files: Object.assign(Files, Files),
Comments: Object.assign(Comments, Comments),
Projects: Object.assign(Projects, Projects),
}

export default Controllers