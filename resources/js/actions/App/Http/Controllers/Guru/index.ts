import DashboardController from './DashboardController';
import SchoolClassController from './SchoolClassController';
import ParticipantController from './ParticipantController';
import ExportController from './ExportController';
const Guru = {
    DashboardController: Object.assign(
        DashboardController,
        DashboardController,
    ),
    SchoolClassController: Object.assign(
        SchoolClassController,
        SchoolClassController,
    ),
    ParticipantController: Object.assign(
        ParticipantController,
        ParticipantController,
    ),
    ExportController: Object.assign(ExportController, ExportController),
};

export default Guru;
