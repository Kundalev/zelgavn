<s:Body>
    <Execute xmlns="http://schemas.microsoft.com/xrm/2011/Contracts/Services"
             xmlns:i="http://www.w3.org/2001/XMLSchema-instance">
        <request xmlns:a="http://schemas.microsoft.com/xrm/2011/Contracts">
            <a:Parameters xmlns:b="http://schemas.datacontract.org/2004/07/System.Collections.Generic">
                @if(!empty($name))
                    <a:KeyValuePairOfstringanyType>
                        <b:key>Name</b:key>
                        <b:value i:type="c:string" xmlns:c="http://www.w3.org/2001/XMLSchema">{{ $name }}</b:value>
                    </a:KeyValuePairOfstringanyType>
                @endif
                @if(!empty($phone))
                    <a:KeyValuePairOfstringanyType>
                        <b:key>Phone</b:key>
                        <b:value i:type="c:string" xmlns:c="http://www.w3.org/2001/XMLSchema">{{ $phone }}</b:value>
                    </a:KeyValuePairOfstringanyType>
                @endif
                @if(!empty($email))
                    <a:KeyValuePairOfstringanyType>
                        <b:key>Email</b:key>
                        <b:value i:type="c:string" xmlns:c="http://www.w3.org/2001/XMLSchema">{{ $email }}</b:value>
                    </a:KeyValuePairOfstringanyType>
                @endif
                @if(!empty($message))
                    <a:KeyValuePairOfstringanyType>
                        <b:key>Description</b:key>
                        <b:value i:type="c:string" xmlns:c="http://www.w3.org/2001/XMLSchema">{{ $message }}</b:value>
                    </a:KeyValuePairOfstringanyType>
                @endif
                <a:KeyValuePairOfstringanyType>
                    <b:key>ExternalSourceId</b:key>
                    <b:value i:type="c:string" xmlns:c="http://www.w3.org/2001/XMLSchema">zelgavan.by</b:value>
                </a:KeyValuePairOfstringanyType>
                <a:KeyValuePairOfstringanyType>
                    <b:key>ExternalSource</b:key>
                    <b:value i:type="c:string" xmlns:c="http://www.w3.org/2001/XMLSchema">zelgavan.by</b:value>
                </a:KeyValuePairOfstringanyType>
                @if(!empty($formName))
                    <a:KeyValuePairOfstringanyType>
                        <b:key>ExternalFormName</b:key>
                        <b:value i:type="c:string" xmlns:c="http://www.w3.org/2001/XMLSchema">{{ $formName }}</b:value>
                    </a:KeyValuePairOfstringanyType>
                @endif
                @if(!empty($keyword))
                    <a:KeyValuePairOfstringanyType>
                        <b:key>UtmKeyword</b:key>
                        <b:value i:type="c:string" xmlns:c="http://www.w3.org/2001/XMLSchema">{{ $keyword }}</b:value>
                    </a:KeyValuePairOfstringanyType>
                @endif
                @if(!empty($campaign))
                    <a:KeyValuePairOfstringanyType>
                        <b:key>UtmCampaign</b:key>
                        <b:value i:type="c:string" xmlns:c="http://www.w3.org/2001/XMLSchema">{{ $campaign }}</b:value>
                    </a:KeyValuePairOfstringanyType>
                @endif
                @if(!empty($source))
                    <a:KeyValuePairOfstringanyType>
                        <b:key>UtmSource</b:key>
                        <b:value i:type="c:string" xmlns:c="http://www.w3.org/2001/XMLSchema">{{ $source }}</b:value>
                    </a:KeyValuePairOfstringanyType>
                @endif
                @if(!empty($medium))
                    <a:KeyValuePairOfstringanyType>
                        <b:key>UtmMedium</b:key>
                        <b:value i:type="c:string" xmlns:c="http://www.w3.org/2001/XMLSchema">{{ $medium }}</b:value>
                    </a:KeyValuePairOfstringanyType>@endif
                @if(!empty($content))
                    <a:KeyValuePairOfstringanyType>
                        <b:key>UtmContent</b:key>
                        <b:value i:type="c:string" xmlns:c="http://www.w3.org/2001/XMLSchema">{{ $content }}</b:value>
                    </a:KeyValuePairOfstringanyType>
                @endif
            </a:Parameters>
            <a:RequestId i:nil="true"/>
            <a:RequestName>ics_createLeadCallFromWebZelgavan</a:RequestName>
        </request>
    </Execute>
</s:Body>
