import BoardController from './BoardController'
import BoardFilesController from './BoardFilesController'
const Boards = {
    BoardController: Object.assign(BoardController, BoardController),
BoardFilesController: Object.assign(BoardFilesController, BoardFilesController),
}

export default Boards