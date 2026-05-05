using System;
using System.Collections.Generic;

namespace App.Data
{
    [Serializable]
    public class ArContentResponseDto
    {
        public SiteDto site;
        public List<HistoricalPhaseDto> phases;
    }
}
