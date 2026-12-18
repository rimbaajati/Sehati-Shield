import AuthenticatedSessionController from './AuthenticatedSessionController';
import RegisteredUserController from './RegisteredUserController';
import ConfirmedPasswordStatusController from './ConfirmedPasswordStatusController';
import ConfirmablePasswordController from './ConfirmablePasswordController';
const Controllers = {
    AuthenticatedSessionController: Object.assign(
        AuthenticatedSessionController,
        AuthenticatedSessionController,
    ),
    RegisteredUserController: Object.assign(
        RegisteredUserController,
        RegisteredUserController,
    ),
    ConfirmedPasswordStatusController: Object.assign(
        ConfirmedPasswordStatusController,
        ConfirmedPasswordStatusController,
    ),
    ConfirmablePasswordController: Object.assign(
        ConfirmablePasswordController,
        ConfirmablePasswordController,
    ),
};

export default Controllers;
