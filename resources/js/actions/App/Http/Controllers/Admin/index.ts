import DashboardController from './DashboardController';
import ParticipantController from './ParticipantController';
import SchoolClassController from './SchoolClassController';
import ReportController from './ReportController';
import ExportController from './ExportController';
import ConsentController from './ConsentController';
import AuditLogController from './AuditLogController';
import ProfileController from './ProfileController';
import SettingController from './SettingController';
import GameController from './GameController';
import ContentController from './ContentController';
import ContentCrudController from './ContentCrudController';
const Admin = {
    DashboardController: Object.assign(
        DashboardController,
        DashboardController,
    ),
    ParticipantController: Object.assign(
        ParticipantController,
        ParticipantController,
    ),
    SchoolClassController: Object.assign(
        SchoolClassController,
        SchoolClassController,
    ),
    ReportController: Object.assign(ReportController, ReportController),
    ExportController: Object.assign(ExportController, ExportController),
    ConsentController: Object.assign(ConsentController, ConsentController),
    AuditLogController: Object.assign(AuditLogController, AuditLogController),
    ProfileController: Object.assign(ProfileController, ProfileController),
    SettingController: Object.assign(SettingController, SettingController),
    GameController: Object.assign(GameController, GameController),
    ContentController: Object.assign(ContentController, ContentController),
    ContentCrudController: Object.assign(
        ContentCrudController,
        ContentCrudController,
    ),
};

export default Admin;
