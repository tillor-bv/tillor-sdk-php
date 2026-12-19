<?php

namespace Tillor\Generated\Orgs\Item;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\AccessControllers\AccessControllersRequestBuilder;
use Tillor\Generated\Orgs\Item\AccessLogs\AccessLogsRequestBuilder;
use Tillor\Generated\Orgs\Item\AccessMethods\AccessMethodsRequestBuilder;
use Tillor\Generated\Orgs\Item\AccessOperations\AccessOperationsRequestBuilder;
use Tillor\Generated\Orgs\Item\AccessPointStateEvents\AccessPointStateEventsRequestBuilder;
use Tillor\Generated\Orgs\Item\AccessPoints\AccessPointsRequestBuilder;
use Tillor\Generated\Orgs\Item\Addresses\AddressesRequestBuilder;
use Tillor\Generated\Orgs\Item\Admisol\AdmisolRequestBuilder;
use Tillor\Generated\Orgs\Item\Attachments\AttachmentsRequestBuilder;
use Tillor\Generated\Orgs\Item\Audit\AuditRequestBuilder;
use Tillor\Generated\Orgs\Item\AutomationHooks\AutomationHooksRequestBuilder;
use Tillor\Generated\Orgs\Item\AutomationRuns\AutomationRunsRequestBuilder;
use Tillor\Generated\Orgs\Item\Automations\AutomationsRequestBuilder;
use Tillor\Generated\Orgs\Item\BankAccounts\BankAccountsRequestBuilder;
use Tillor\Generated\Orgs\Item\BankTransactions\BankTransactionsRequestBuilder;
use Tillor\Generated\Orgs\Item\Booking\BookingRequestBuilder;
use Tillor\Generated\Orgs\Item\Calls\CallsRequestBuilder;
use Tillor\Generated\Orgs\Item\Comments\CommentsRequestBuilder;
use Tillor\Generated\Orgs\Item\ConnectorDeviceKeyRequests\ConnectorDeviceKeyRequestsRequestBuilder;
use Tillor\Generated\Orgs\Item\ConnectorDeviceKeys\ConnectorDeviceKeysRequestBuilder;
use Tillor\Generated\Orgs\Item\Connector\ConnectorRequestBuilder;
use Tillor\Generated\Orgs\Item\Connectors\ConnectorsRequestBuilder;
use Tillor\Generated\Orgs\Item\Consumption\ConsumptionRequestBuilder;
use Tillor\Generated\Orgs\Item\Contacts\ContactsRequestBuilder;
use Tillor\Generated\Orgs\Item\ControllerGroups\ControllerGroupsRequestBuilder;
use Tillor\Generated\Orgs\Item\ControllerPaymentPoints\ControllerPaymentPointsRequestBuilder;
use Tillor\Generated\Orgs\Item\ControllerShortLinks\ControllerShortLinksRequestBuilder;
use Tillor\Generated\Orgs\Item\ControllerStarts\ControllerStartsRequestBuilder;
use Tillor\Generated\Orgs\Item\ControllerTariffPlans\ControllerTariffPlansRequestBuilder;
use Tillor\Generated\Orgs\Item\Controllers\ControllersRequestBuilder;
use Tillor\Generated\Orgs\Item\CustomFields\CustomFieldsRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\CustomersRequestBuilder;
use Tillor\Generated\Orgs\Item\Documents\DocumentsRequestBuilder;
use Tillor\Generated\Orgs\Item\EmailNotificationDeliveries\EmailNotificationDeliveriesRequestBuilder;
use Tillor\Generated\Orgs\Item\Holidays\HolidaysRequestBuilder;
use Tillor\Generated\Orgs\Item\IdentityDocumentReader\IdentityDocumentReaderRequestBuilder;
use Tillor\Generated\Orgs\Item\IdentityDocumentScans\IdentityDocumentScansRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\InboxRequestBuilder;
use Tillor\Generated\Orgs\Item\IntegrationAlarms\IntegrationAlarmsRequestBuilder;
use Tillor\Generated\Orgs\Item\Integrations\IntegrationsRequestBuilder;
use Tillor\Generated\Orgs\Item\InvoiceItems\InvoiceItemsRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\InvoicesRequestBuilder;
use Tillor\Generated\Orgs\Item\LedgerOpeningBalances\LedgerOpeningBalancesRequestBuilder;
use Tillor\Generated\Orgs\Item\MandateAgreements\MandateAgreementsRequestBuilder;
use Tillor\Generated\Orgs\Item\Mandates\MandatesRequestBuilder;
use Tillor\Generated\Orgs\Item\MeterCabinets\MeterCabinetsRequestBuilder;
use Tillor\Generated\Orgs\Item\Meters\MetersRequestBuilder;
use Tillor\Generated\Orgs\Item\Misc\MiscRequestBuilder;
use Tillor\Generated\Orgs\Item\Mqtt\MqttRequestBuilder;
use Tillor\Generated\Orgs\Item\NativeDeviceSounds\NativeDeviceSoundsRequestBuilder;
use Tillor\Generated\Orgs\Item\NativeDevices\NativeDevicesRequestBuilder;
use Tillor\Generated\Orgs\Item\NfcTagTransactions\NfcTagTransactionsRequestBuilder;
use Tillor\Generated\Orgs\Item\NfcTags\NfcTagsRequestBuilder;
use Tillor\Generated\Orgs\Item\NotificationInbox\NotificationInboxRequestBuilder;
use Tillor\Generated\Orgs\Item\Notifications\NotificationsRequestBuilder;
use Tillor\Generated\Orgs\Item\Occupations\OccupationsRequestBuilder;
use Tillor\Generated\Orgs\Item\OrganizationSettings\OrganizationSettingsRequestBuilder;
use Tillor\Generated\Orgs\Item\Organization\OrganizationRequestBuilder;
use Tillor\Generated\Orgs\Item\PaymentGroups\PaymentGroupsRequestBuilder;
use Tillor\Generated\Orgs\Item\PaymentReports\PaymentReportsRequestBuilder;
use Tillor\Generated\Orgs\Item\Payments\PaymentsRequestBuilder;
use Tillor\Generated\Orgs\Item\Peppol\PeppolRequestBuilder;
use Tillor\Generated\Orgs\Item\PostNotificationDeliveries\PostNotificationDeliveriesRequestBuilder;
use Tillor\Generated\Orgs\Item\Post\PostRequestBuilder;
use Tillor\Generated\Orgs\Item\PrintQueue\PrintQueueRequestBuilder;
use Tillor\Generated\Orgs\Item\Printer\PrinterRequestBuilder;
use Tillor\Generated\Orgs\Item\Products\ProductsRequestBuilder;
use Tillor\Generated\Orgs\Item\PushNotificationDeliveries\PushNotificationDeliveriesRequestBuilder;
use Tillor\Generated\Orgs\Item\Realtime\RealtimeRequestBuilder;
use Tillor\Generated\Orgs\Item\ReservationGroups\ReservationGroupsRequestBuilder;
use Tillor\Generated\Orgs\Item\Reservations\ReservationsRequestBuilder;
use Tillor\Generated\Orgs\Item\Scim\ScimRequestBuilder;
use Tillor\Generated\Orgs\Item\Search\SearchRequestBuilder;
use Tillor\Generated\Orgs\Item\SignatureRequests\SignatureRequestsRequestBuilder;
use Tillor\Generated\Orgs\Item\SmsNotificationDeliveries\SmsNotificationDeliveriesRequestBuilder;
use Tillor\Generated\Orgs\Item\StaffGroups\StaffGroupsRequestBuilder;
use Tillor\Generated\Orgs\Item\TaskLabels\TaskLabelsRequestBuilder;
use Tillor\Generated\Orgs\Item\TaskLinks\TaskLinksRequestBuilder;
use Tillor\Generated\Orgs\Item\TaskShares\TaskSharesRequestBuilder;
use Tillor\Generated\Orgs\Item\TaskViews\TaskViewsRequestBuilder;
use Tillor\Generated\Orgs\Item\Tasks\TasksRequestBuilder;
use Tillor\Generated\Orgs\Item\Terminals\TerminalsRequestBuilder;
use Tillor\Generated\Orgs\Item\TerrainTypes\TerrainTypesRequestBuilder;
use Tillor\Generated\Orgs\Item\Terrains\TerrainsRequestBuilder;
use Tillor\Generated\Orgs\Item\Thermostats\ThermostatsRequestBuilder;
use Tillor\Generated\Orgs\Item\VehiclePresences\VehiclePresencesRequestBuilder;
use Tillor\Generated\Orgs\Item\Vies\ViesRequestBuilder;
use Tillor\Generated\Orgs\Item\WalletPass\WalletPassRequestBuilder;
use Tillor\Generated\Orgs\Item\Weather\WeatherRequestBuilder;
use Tillor\Generated\Orgs\Item\Webhooks\WebhooksRequestBuilder;
use Tillor\Generated\Orgs\Item\WhatsappNotificationDeliveries\WhatsappNotificationDeliveriesRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}
*/
class WithOrganizationItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The accessControllers property
    */
    public function accessControllers(): AccessControllersRequestBuilder {
        return new AccessControllersRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The accessLogs property
    */
    public function accessLogs(): AccessLogsRequestBuilder {
        return new AccessLogsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The accessMethods property
    */
    public function accessMethods(): AccessMethodsRequestBuilder {
        return new AccessMethodsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The accessOperations property
    */
    public function accessOperations(): AccessOperationsRequestBuilder {
        return new AccessOperationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The accessPoints property
    */
    public function accessPoints(): AccessPointsRequestBuilder {
        return new AccessPointsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The accessPointStateEvents property
    */
    public function accessPointStateEvents(): AccessPointStateEventsRequestBuilder {
        return new AccessPointStateEventsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The addresses property
    */
    public function addresses(): AddressesRequestBuilder {
        return new AddressesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The admisol property
    */
    public function admisol(): AdmisolRequestBuilder {
        return new AdmisolRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The attachments property
    */
    public function attachments(): AttachmentsRequestBuilder {
        return new AttachmentsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The audit property
    */
    public function audit(): AuditRequestBuilder {
        return new AuditRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The automationHooks property
    */
    public function automationHooks(): AutomationHooksRequestBuilder {
        return new AutomationHooksRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The automationRuns property
    */
    public function automationRuns(): AutomationRunsRequestBuilder {
        return new AutomationRunsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The automations property
    */
    public function automations(): AutomationsRequestBuilder {
        return new AutomationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The bankAccounts property
    */
    public function bankAccounts(): BankAccountsRequestBuilder {
        return new BankAccountsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The bankTransactions property
    */
    public function bankTransactions(): BankTransactionsRequestBuilder {
        return new BankTransactionsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The booking property
    */
    public function booking(): BookingRequestBuilder {
        return new BookingRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The calls property
    */
    public function calls(): CallsRequestBuilder {
        return new CallsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The comments property
    */
    public function comments(): CommentsRequestBuilder {
        return new CommentsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The connector property
    */
    public function connector(): ConnectorRequestBuilder {
        return new ConnectorRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The connectorDeviceKeyRequests property
    */
    public function connectorDeviceKeyRequests(): ConnectorDeviceKeyRequestsRequestBuilder {
        return new ConnectorDeviceKeyRequestsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The connectorDeviceKeys property
    */
    public function connectorDeviceKeys(): ConnectorDeviceKeysRequestBuilder {
        return new ConnectorDeviceKeysRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The connectors property
    */
    public function connectors(): ConnectorsRequestBuilder {
        return new ConnectorsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The consumption property
    */
    public function consumption(): ConsumptionRequestBuilder {
        return new ConsumptionRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The contacts property
    */
    public function contacts(): ContactsRequestBuilder {
        return new ContactsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The controllerGroups property
    */
    public function controllerGroups(): ControllerGroupsRequestBuilder {
        return new ControllerGroupsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The controllerPaymentPoints property
    */
    public function controllerPaymentPoints(): ControllerPaymentPointsRequestBuilder {
        return new ControllerPaymentPointsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The controllers property
    */
    public function controllers(): ControllersRequestBuilder {
        return new ControllersRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The controllerShortLinks property
    */
    public function controllerShortLinks(): ControllerShortLinksRequestBuilder {
        return new ControllerShortLinksRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The controllerStarts property
    */
    public function controllerStarts(): ControllerStartsRequestBuilder {
        return new ControllerStartsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The controllerTariffPlans property
    */
    public function controllerTariffPlans(): ControllerTariffPlansRequestBuilder {
        return new ControllerTariffPlansRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The customers property
    */
    public function customers(): CustomersRequestBuilder {
        return new CustomersRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The customFields property
    */
    public function customFields(): CustomFieldsRequestBuilder {
        return new CustomFieldsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The documents property
    */
    public function documents(): DocumentsRequestBuilder {
        return new DocumentsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The emailNotificationDeliveries property
    */
    public function emailNotificationDeliveries(): EmailNotificationDeliveriesRequestBuilder {
        return new EmailNotificationDeliveriesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The holidays property
    */
    public function holidays(): HolidaysRequestBuilder {
        return new HolidaysRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The identityDocumentReader property
    */
    public function identityDocumentReader(): IdentityDocumentReaderRequestBuilder {
        return new IdentityDocumentReaderRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The identityDocumentScans property
    */
    public function identityDocumentScans(): IdentityDocumentScansRequestBuilder {
        return new IdentityDocumentScansRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The inbox property
    */
    public function inbox(): InboxRequestBuilder {
        return new InboxRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The integrationAlarms property
    */
    public function integrationAlarms(): IntegrationAlarmsRequestBuilder {
        return new IntegrationAlarmsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The integrations property
    */
    public function integrations(): IntegrationsRequestBuilder {
        return new IntegrationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The invoiceItems property
    */
    public function invoiceItems(): InvoiceItemsRequestBuilder {
        return new InvoiceItemsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The invoices property
    */
    public function invoices(): InvoicesRequestBuilder {
        return new InvoicesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The ledgerOpeningBalances property
    */
    public function ledgerOpeningBalances(): LedgerOpeningBalancesRequestBuilder {
        return new LedgerOpeningBalancesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The mandateAgreements property
    */
    public function mandateAgreements(): MandateAgreementsRequestBuilder {
        return new MandateAgreementsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The mandates property
    */
    public function mandates(): MandatesRequestBuilder {
        return new MandatesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The meterCabinets property
    */
    public function meterCabinets(): MeterCabinetsRequestBuilder {
        return new MeterCabinetsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The meters property
    */
    public function meters(): MetersRequestBuilder {
        return new MetersRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The misc property
    */
    public function misc(): MiscRequestBuilder {
        return new MiscRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The mqtt property
    */
    public function mqtt(): MqttRequestBuilder {
        return new MqttRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The nativeDevices property
    */
    public function nativeDevices(): NativeDevicesRequestBuilder {
        return new NativeDevicesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The nativeDeviceSounds property
    */
    public function nativeDeviceSounds(): NativeDeviceSoundsRequestBuilder {
        return new NativeDeviceSoundsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The nfcTags property
    */
    public function nfcTags(): NfcTagsRequestBuilder {
        return new NfcTagsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The nfcTagTransactions property
    */
    public function nfcTagTransactions(): NfcTagTransactionsRequestBuilder {
        return new NfcTagTransactionsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The notificationInbox property
    */
    public function notificationInbox(): NotificationInboxRequestBuilder {
        return new NotificationInboxRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The notifications property
    */
    public function notifications(): NotificationsRequestBuilder {
        return new NotificationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The occupations property
    */
    public function occupations(): OccupationsRequestBuilder {
        return new OccupationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The organization property
    */
    public function organization(): OrganizationRequestBuilder {
        return new OrganizationRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The organizationSettings property
    */
    public function organizationSettings(): OrganizationSettingsRequestBuilder {
        return new OrganizationSettingsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The paymentGroups property
    */
    public function paymentGroups(): PaymentGroupsRequestBuilder {
        return new PaymentGroupsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The paymentReports property
    */
    public function paymentReports(): PaymentReportsRequestBuilder {
        return new PaymentReportsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The payments property
    */
    public function payments(): PaymentsRequestBuilder {
        return new PaymentsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The peppol property
    */
    public function peppol(): PeppolRequestBuilder {
        return new PeppolRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The postNotificationDeliveries property
    */
    public function postNotificationDeliveries(): PostNotificationDeliveriesRequestBuilder {
        return new PostNotificationDeliveriesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The postPath property
    */
    public function postPath(): PostRequestBuilder {
        return new PostRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The printer property
    */
    public function printer(): PrinterRequestBuilder {
        return new PrinterRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The printQueue property
    */
    public function printQueue(): PrintQueueRequestBuilder {
        return new PrintQueueRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The products property
    */
    public function products(): ProductsRequestBuilder {
        return new ProductsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The pushNotificationDeliveries property
    */
    public function pushNotificationDeliveries(): PushNotificationDeliveriesRequestBuilder {
        return new PushNotificationDeliveriesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The realtime property
    */
    public function realtime(): RealtimeRequestBuilder {
        return new RealtimeRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The reservationGroups property
    */
    public function reservationGroups(): ReservationGroupsRequestBuilder {
        return new ReservationGroupsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The reservations property
    */
    public function reservations(): ReservationsRequestBuilder {
        return new ReservationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The scim property
    */
    public function scim(): ScimRequestBuilder {
        return new ScimRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The search property
    */
    public function search(): SearchRequestBuilder {
        return new SearchRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The signatureRequests property
    */
    public function signatureRequests(): SignatureRequestsRequestBuilder {
        return new SignatureRequestsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The smsNotificationDeliveries property
    */
    public function smsNotificationDeliveries(): SmsNotificationDeliveriesRequestBuilder {
        return new SmsNotificationDeliveriesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The staffGroups property
    */
    public function staffGroups(): StaffGroupsRequestBuilder {
        return new StaffGroupsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The taskLabels property
    */
    public function taskLabels(): TaskLabelsRequestBuilder {
        return new TaskLabelsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The taskLinks property
    */
    public function taskLinks(): TaskLinksRequestBuilder {
        return new TaskLinksRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The tasks property
    */
    public function tasks(): TasksRequestBuilder {
        return new TasksRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The taskShares property
    */
    public function taskShares(): TaskSharesRequestBuilder {
        return new TaskSharesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The taskViews property
    */
    public function taskViews(): TaskViewsRequestBuilder {
        return new TaskViewsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The terminals property
    */
    public function terminals(): TerminalsRequestBuilder {
        return new TerminalsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The terrains property
    */
    public function terrains(): TerrainsRequestBuilder {
        return new TerrainsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The terrainTypes property
    */
    public function terrainTypes(): TerrainTypesRequestBuilder {
        return new TerrainTypesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The thermostats property
    */
    public function thermostats(): ThermostatsRequestBuilder {
        return new ThermostatsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The vehiclePresences property
    */
    public function vehiclePresences(): VehiclePresencesRequestBuilder {
        return new VehiclePresencesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The vies property
    */
    public function vies(): ViesRequestBuilder {
        return new ViesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The walletPass property
    */
    public function walletPass(): WalletPassRequestBuilder {
        return new WalletPassRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The weather property
    */
    public function weather(): WeatherRequestBuilder {
        return new WeatherRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The webhooks property
    */
    public function webhooks(): WebhooksRequestBuilder {
        return new WebhooksRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The whatsappNotificationDeliveries property
    */
    public function whatsappNotificationDeliveries(): WhatsappNotificationDeliveriesRequestBuilder {
        return new WhatsappNotificationDeliveriesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new WithOrganizationItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Returns an organization by ID if the user has access. Same result as `GET /organizations/{id}`.
     * @param WithOrganizationItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<WithOrganizationGetResponse|null>
     * @throws Exception
    */
    public function get(?WithOrganizationItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '400' => [TillorError::class, 'createFromDiscriminatorValue'],
                '401' => [TillorError::class, 'createFromDiscriminatorValue'],
                '403' => [TillorError::class, 'createFromDiscriminatorValue'],
                '404' => [TillorError::class, 'createFromDiscriminatorValue'],
                '409' => [ConflictError::class, 'createFromDiscriminatorValue'],
                '410' => [TillorError::class, 'createFromDiscriminatorValue'],
                '416' => [TillorError::class, 'createFromDiscriminatorValue'],
                '422' => [UnprocessableContentError::class, 'createFromDiscriminatorValue'],
                '429' => [TooManyRequestsError::class, 'createFromDiscriminatorValue'],
                '500' => [TillorError::class, 'createFromDiscriminatorValue'],
                '503' => [TillorError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [WithOrganizationGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Returns an organization by ID if the user has access. Same result as `GET /organizations/{id}`.
     * @param WithOrganizationItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?WithOrganizationItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return WithOrganizationItemRequestBuilder
    */
    public function withUrl(string $rawUrl): WithOrganizationItemRequestBuilder {
        return new WithOrganizationItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
