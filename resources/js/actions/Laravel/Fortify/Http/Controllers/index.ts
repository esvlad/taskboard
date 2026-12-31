import AuthenticatedSessionController from './AuthenticatedSessionController'
import ProfileInformationController from './ProfileInformationController'
import PasswordController from './PasswordController'
import ConfirmablePasswordController from './ConfirmablePasswordController'
import ConfirmedPasswordStatusController from './ConfirmedPasswordStatusController'
const Controllers = {
    AuthenticatedSessionController: Object.assign(AuthenticatedSessionController, AuthenticatedSessionController),
ProfileInformationController: Object.assign(ProfileInformationController, ProfileInformationController),
PasswordController: Object.assign(PasswordController, PasswordController),
ConfirmablePasswordController: Object.assign(ConfirmablePasswordController, ConfirmablePasswordController),
ConfirmedPasswordStatusController: Object.assign(ConfirmedPasswordStatusController, ConfirmedPasswordStatusController),
}

export default Controllers