import DashboardController from './DashboardController'
import Profile from './Profile'
import Users from './Users'
import Files from './Files'
import Comments from './Comments'
import Projects from './Projects'
import Boards from './Boards'
import Cards from './Cards'
const Controllers = {
    DashboardController: Object.assign(DashboardController, DashboardController),
Profile: Object.assign(Profile, Profile),
Users: Object.assign(Users, Users),
Files: Object.assign(Files, Files),
Comments: Object.assign(Comments, Comments),
Projects: Object.assign(Projects, Projects),
Boards: Object.assign(Boards, Boards),
Cards: Object.assign(Cards, Cards),
}

export default Controllers