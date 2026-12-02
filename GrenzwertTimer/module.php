<?php

class GrenzwertTimer extends IPSModule
{
    public function Create()
    {
        parent::Create();

        $this->RegisterPropertyInteger('SourceVariableID', 0);
        $this->RegisterPropertyFloat('Threshold', 0.0);
        $this->RegisterPropertyInteger('DurationSeconds', 60);
        $this->RegisterPropertyInteger('NachlaufAnzeige', 10);

        $this->RegisterAttributeInteger('RegisteredSourceID', 0);

        $this->RegisterVariableBoolean('Aktiv', 'Aktiv', '~Switch');
        $this->EnableAction('Aktiv');
        $this->RegisterVariableBoolean('Anzeige', 'Anzeige', '~Switch');
        $this->RegisterVariableBoolean('Fertig', 'Fertig', '~Switch');
        $this->RegisterVariableBoolean('Läuft', 'Läuft', '~Switch');

        $this->RegisterTimer('CompletionTimer', 0,
            'GWT_CompleteCycle($_IPS[\'TARGET\']);');
        $this->RegisterTimer('NachlaufTimer', 0,
            'GWT_EndDisplay($_IPS[\'TARGET\']);');
    }

    public function ApplyChanges()
    {
        parent::ApplyChanges();

        $oldID = $this->ReadAttributeInteger('RegisteredSourceID');
        if ($oldID > 0) {
            $this->UnregisterMessage($oldID, VM_UPDATE);
        }

        $this->SetTimerInterval('CompletionTimer', 0);
        $this->SetTimerInterval('NachlaufTimer', 0);

        $sourceID = $this->ReadPropertyInteger('SourceVariableID');
        $this->WriteAttributeInteger('RegisteredSourceID', 0);

        if ($sourceID > 0 && IPS_VariableExists($sourceID)) {
            $variable = IPS_GetVariable($sourceID);
            if ($variable['VariableType'] === 1 || $variable['VariableType'] === 2) {
                $this->RegisterMessage($sourceID, VM_UPDATE);
                $this->WriteAttributeInteger('RegisteredSourceID', $sourceID);
            }
        }

        if (!$this->GetValue('Aktiv')) {
            $this->ResetStates();
            return;
        }

        $this->EvaluateSource();
    }

    public function GetConfigurationForm()
    {
        return file_get_contents(__DIR__ . '/form.json');
    }

    public function MessageSink($TimeStamp, $SenderID, $Message, $Data)
    {
        if ($Message === VM_UPDATE &&
            $SenderID === $this->ReadPropertyInteger('SourceVariableID') &&
            $this->GetValue('Aktiv')) {
            $this->EvaluateSource();
        }
    }

    public function RequestAction($Ident, $Value)
    {
        if ($Ident === 'GWT_CompleteCycle') {
            $this->CompleteCycle();
            return;
        }
        if ($Ident === 'GWT_EndDisplay') {
            $this->EndDisplay();
            return;
        }
        if ($Ident !== 'Aktiv') {
            throw new Exception('Invalid Ident: ' . $Ident);
        }

        $active = (bool) $Value;
        $this->SetValue('Aktiv', $active);

        if ($active) {
            $this->EvaluateSource();
        } else {
            $this->ResetStates();
        }
    }

    public function CompleteCycle()
    {
        if (!$this->GetValue('Aktiv')) {
            $this->ResetStates();
            return;
        }

        $this->SetTimerInterval('CompletionTimer', 0);
        $this->SetValue('Fertig', true);
        $this->SetValue('Läuft', false);

        $delay = max(0, $this->ReadPropertyInteger('NachlaufAnzeige'));
        if ($delay === 0) {
            $this->SetValue('Anzeige', false);
        } else {
            $this->SetTimerInterval('NachlaufTimer', $delay * 1000);
        }
    }

    public function EndDisplay()
    {
        $this->SetTimerInterval('NachlaufTimer', 0);
        if ($this->GetValue('Aktiv')) {
            $this->SetValue('Anzeige', false);
        }
    }

    private function EvaluateSource()
    {
        if (!$this->GetValue('Aktiv')) {
            $this->ResetStates();
            return;
        }

        $sourceID = $this->ReadPropertyInteger('SourceVariableID');
        if ($sourceID <= 0 || !IPS_VariableExists($sourceID)) {
            $this->SetTimerInterval('CompletionTimer', 0);
            $this->SetTimerInterval('NachlaufTimer', 0);
            $this->SetValue('Anzeige', false);
            $this->SetValue('Fertig', false);
            $this->SetValue('Läuft', false);
            $this->SetStatus(IS_INVALID);
            return;
        }

        $variable = IPS_GetVariable($sourceID);
        if ($variable['VariableType'] !== 1 && $variable['VariableType'] !== 2) {
            $this->SetStatus(IS_INVALID);
            return;
        }

        $this->SetStatus(IS_ACTIVE);
        $value = GetValue($sourceID);
        $threshold = $this->ReadPropertyFloat('Threshold');

        if ($value > $threshold) {
            $this->SetTimerInterval('CompletionTimer', 0);
            $this->SetTimerInterval('NachlaufTimer', 0);
            $this->SetValue('Läuft', true);
            $this->SetValue('Anzeige', true);
            $this->SetValue('Fertig', false);
            return;
        }

        if ($value < $threshold && !$this->GetValue('Fertig') &&
            $this->GetTimerInterval('CompletionTimer') === 0) {
            $duration = max(0, $this->ReadPropertyInteger('DurationSeconds'));
            if ($duration === 0) {
                $this->CompleteCycle();
            } else {
                $this->SetTimerInterval('CompletionTimer', $duration * 1000);
            }
        }
        // Bei exakt gleichem Grenzwert bleibt der aktuelle Zustand erhalten.
    }

    private function ResetStates()
    {
        $this->SetTimerInterval('CompletionTimer', 0);
        $this->SetTimerInterval('NachlaufTimer', 0);
        $this->SetValue('Anzeige', false);
        $this->SetValue('Fertig', false);
        $this->SetValue('Läuft', false);
    }
}

function GWT_CompleteCycle($InstanceID)
{
    if (IPS_InstanceExists($InstanceID)) {
        IPS_GetInstance($InstanceID);
        // Timer-Callback wird über eine öffentliche Instanzmethode ausgeführt.
        IPS_RequestAction($InstanceID, 'GWT_CompleteCycle', true);
    }
}

function GWT_EndDisplay($InstanceID)
{
    if (IPS_InstanceExists($InstanceID)) {
        IPS_RequestAction($InstanceID, 'GWT_EndDisplay', true);
    }
}
