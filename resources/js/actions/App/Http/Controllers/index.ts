import Auth from './Auth'
import DashboardController from './DashboardController'
import WorkController from './WorkController'
import PortfolioController from './PortfolioController'
import ProfileController from './ProfileController'
import StudentController from './StudentController'
import PeriodController from './PeriodController'
import ExportController from './ExportController'

const Controllers = {
    Auth: Object.assign(Auth, Auth),
    DashboardController: Object.assign(DashboardController, DashboardController),
    WorkController: Object.assign(WorkController, WorkController),
    PortfolioController: Object.assign(PortfolioController, PortfolioController),
    ProfileController: Object.assign(ProfileController, ProfileController),
    StudentController: Object.assign(StudentController, StudentController),
    PeriodController: Object.assign(PeriodController, PeriodController),
    ExportController: Object.assign(ExportController, ExportController),
}

export default Controllers